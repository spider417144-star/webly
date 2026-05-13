# Rajasthan Vacations Website

This repository contains the restored PHP website for Rajasthan Vacations.

## Run Locally With XAMPP

1. Install or open XAMPP.
2. Copy the `public_html` folder contents into:

   ```text
   C:\xampp\htdocs\rajasthan
   ```

   The final path should look like:

   ```text
   C:\xampp\htdocs\rajasthan\index.php
   ```

3. Start MySQL from XAMPP.
4. Import the databases:

   ```powershell
   C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE IF NOT EXISTS rajasxsw_db DEFAULT CHARACTER SET latin1; CREATE DATABASE IF NOT EXISTS rajasxsw_welcome DEFAULT CHARACTER SET latin1; CREATE USER IF NOT EXISTS 'rajasxsw_amit'@'localhost' IDENTIFIED BY '987654321'; GRANT ALL PRIVILEGES ON rajasxsw_welcome.* TO 'rajasxsw_amit'@'localhost'; FLUSH PRIVILEGES;"
   cmd /c "C:\xampp\mysql\bin\mysql.exe -uroot rajasxsw_db < database\rajasxsw_db.sql"
   cmd /c "C:\xampp\mysql\bin\mysql.exe -uroot rajasxsw_welcome < database\rajasxsw_welcome.sql"
   ```

5. Start Apache from XAMPP.

   If port `80` is busy, change this line in `C:\xampp\apache\conf\httpd.conf`:

   ```apache
   Listen 80
   ```

   to:

   ```apache
   Listen 8081
   ```

6. Open the website:

   ```text
   http://localhost/rajasthan/
   ```

   If Apache is using port `8081`, open:

   ```text
   http://localhost:8081/rajasthan/
   ```

## Folder Guide

- `public_html/` - PHP website files and assets.
- `database/rajasxsw_db.sql` - Main website database.
- `database/rajasxsw_welcome.sql` - Hotel Welcome database.

## Current Local Test

This site was tested locally with XAMPP on:

```text
http://127.0.0.1:8081/rajasthan/
```
