# E-Insurance Management System

A PHP Insurance Management System with Admin, Staff, and Customer portals supporting **Cloudflare D1** (for Render cloud deployment) and **MySQL** (for local XAMPP).

## Local Setup (Windows / XAMPP)

1. Start **MySQL** from XAMPP Control Panel (`C:\xampp\xampp-control.exe`).
2. Import `E-Insurance/MySQL/Database.sql` into a MySQL database named `E-Insurance` (already imported if running locally).
3. Double-click `run_project.bat` or run:
   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000 -t E-Insurance\Script E-Insurance\Script\router.php
   ```
4. Open `http://127.0.0.1:8000` in your browser.

### Default Admin Credentials
- **Username:** `admin`
- **Password:** `admin123`

## Deploying to Render with Cloudflare D1

This repository includes `Dockerfile`, `.dockerignore`, `render.yaml`, and a Cloudflare D1 adapter (`E-Insurance/Script/db/d1.php`).

1. Create a Cloudflare D1 database and import `E-Insurance/MySQL/Database.sqlite.sql` (or let the app auto-import on first visit).
2. Push this repository to GitHub.
3. On [Render](https://dashboard.render.com), create/open your **Web Service** (`Runtime: Docker`).
4. Set these Environment Variables in Render:
   - `CF_API_TOKEN`
   - `CF_ACCOUNT_ID`
   - `CF_D1_DATABASE_ID`
5. Deploy and log in with `admin` / `admin123`.
