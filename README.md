# E-Insurance Management System

A PHP + MySQL Insurance Management System with Admin, Staff, and Customer portals.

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

## Deploying to Render (Docker + External MySQL)

This repository includes `Dockerfile`, `.dockerignore`, and `render.yaml` configured for Render.

1. Create a MySQL database on any cloud MySQL provider (e.g., Aiven, TiDB Cloud, or Railway) and import `E-Insurance/MySQL/Database.sql`.
2. Push this repository to GitHub.
3. On [Render](https://dashboard.render.com), create a **New Web Service** (or **New Blueprint**) connected to your repo (`Runtime: Docker`).
4. Set the following Environment Variables in Render:
   - `DB_HOST`
   - `DB_PORT` (e.g. `3306` or your provider's port)
   - `DB_NAME` (e.g. `E-Insurance`)
   - `DB_USER`
   - `DB_PASS`
5. Deploy and access your live Render URL.
