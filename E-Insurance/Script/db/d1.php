<?php
/**
 * Cloudflare D1 REST API PDO-compatible adapter.
 * Uses D1's /raw endpoint so positional ($row[0], $row[18], ...) and associative ($row['email'])
 * keys both match MySQL PDO::FETCH_BOTH behavior, including multi-table LEFT JOINs.
 */

class D1PDOStatement {
    private $pdo;
    private $sql;
    private $columns = [];
    private $rows = [];
    private $cursor = 0;

    public function __construct(D1PDO $pdo, $sql) {
        $this->pdo = $pdo;
        $this->sql = $sql;
    }

    public function execute($params = []) {
        $normalized = [];
        if (is_array($params)) {
            foreach (array_values($params) as $val) {
                if (is_bool($val)) {
                    $normalized[] = $val ? 1 : 0;
                } else {
                    $normalized[] = $val;
                }
            }
        }
        $res = $this->pdo->requestRaw($this->sql, $normalized);
        $this->columns = isset($res['columns']) && is_array($res['columns']) ? $res['columns'] : [];
        $this->rows = isset($res['rows']) && is_array($res['rows']) ? $res['rows'] : [];
        $this->cursor = 0;
        return true;
    }

    public function fetchAll($mode = PDO::FETCH_BOTH) {
        $out = [];
        foreach ($this->rows as $rawRow) {
            $out[] = $this->formatRow($rawRow, $mode);
        }
        return $out;
    }

    public function fetch($mode = PDO::FETCH_BOTH) {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }
        $row = $this->rows[$this->cursor++];
        return $this->formatRow($row, $mode);
    }

    public function rowCount() {
        return $this->pdo->getLastChanges();
    }

    private function formatRow($rawRow, $mode) {
        if ($mode === PDO::FETCH_NUM) {
            return array_values($rawRow);
        }
        $assoc = [];
        foreach ($this->columns as $idx => $colName) {
            $assoc[$colName] = array_key_exists($idx, $rawRow) ? $rawRow[$idx] : null;
        }
        if ($mode === PDO::FETCH_ASSOC) {
            return $assoc;
        }
        // PDO::FETCH_BOTH: numeric indices + associative keys
        $both = array_values($rawRow);
        foreach ($this->columns as $idx => $colName) {
            $both[$colName] = array_key_exists($idx, $rawRow) ? $rawRow[$idx] : null;
        }
        return $both;
    }
}

class D1PDO {
    private $accountId;
    private $databaseId;
    private $apiToken;
    private $lastChanges = 0;
    private $lastInsertId = '0';
    private static $curlHandle = null;

    public function __construct($accountId, $databaseId, $apiToken) {
        $this->accountId = $accountId;
        $this->databaseId = $databaseId;
        $this->apiToken = $apiToken;
    }

    public function setAttribute($attribute, $value) {
        return true;
    }

    public function prepare($sql) {
        return new D1PDOStatement($this, $sql);
    }

    public function query($sql) {
        $stmt = $this->prepare($sql);
        $stmt->execute([]);
        return $stmt;
    }

    public function exec($sql) {
        $this->requestRaw($sql, []);
        return $this->lastChanges;
    }

    public function lastInsertId($name = null) {
        return $this->lastInsertId;
    }

    public function getLastChanges() {
        return $this->lastChanges;
    }

    public function requestRaw($sql, array $params = []) {
        $url = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/raw',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );

        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = array_values($params);
        }
        $jsonBody = json_encode($payload);

        $headers = [
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
        ];

        $httpCode = 0;
        $responseBody = '';

        if (function_exists('curl_init')) {
            if (self::$curlHandle === null) {
                self::$curlHandle = curl_init();
            }
            $ch = self::$curlHandle;
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $jsonBody,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
            ]);
            $responseBody = curl_exec($ch);
            $curlErr = curl_error($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($responseBody === false) {
                throw new PDOException('Cloudflare D1 network error: ' . $curlErr);
            }
        } else {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => implode("\r\n", $headers) . "\r\n",
                    'content' => $jsonBody,
                    'timeout' => 30,
                    'ignore_errors' => true,
                ],
            ]);
            $responseBody = @file_get_contents($url, false, $ctx);
            if ($responseBody === false) {
                throw new PDOException('Cloudflare D1 network error (stream)');
            }
            if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
                $httpCode = (int)$m[1];
            }
        }

        $data = json_decode($responseBody, true);
        if (!is_array($data)) {
            throw new PDOException('Cloudflare D1 invalid JSON response (HTTP ' . $httpCode . ')');
        }

        if ($httpCode >= 400 || empty($data['success'])) {
            $errMsg = 'Cloudflare D1 error';
            if (!empty($data['errors'][0]['message'])) {
                $errMsg = $data['errors'][0]['message'];
            } elseif (!empty($data['messages'][0]['message'])) {
                $errMsg = $data['messages'][0]['message'];
            }
            if (stripos($errMsg, 'no such table') !== false) {
                throw new PDOException('SQLSTATE[42S02]: ' . $errMsg);
            }
            throw new PDOException($errMsg);
        }

        $firstResult = isset($data['result'][0]) ? $data['result'][0] : [];
        if (isset($firstResult['meta'])) {
            $this->lastChanges = isset($firstResult['meta']['changes']) ? (int)$firstResult['meta']['changes'] : 0;
            $this->lastInsertId = isset($firstResult['meta']['last_row_id']) ? (string)$firstResult['meta']['last_row_id'] : '0';
        }

        return isset($firstResult['results']) && is_array($firstResult['results'])
            ? $firstResult['results']
            : ['columns' => [], 'rows' => []];
    }
}
?>