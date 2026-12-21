# RiseO Solutions - Hostinger Deployment Guide

This guide provides simple, step-by-step instructions to get your RiseO Solutions Laravel application live on Hostinger.

---

## What is Pre-Prepared for You:
1. **`riseo-solutions-deployment.zip`**: Complete production-ready package with all built assets (`public/build` and minified `frontend.css`), vendor dependencies, and root `.htaccess`.
2. **`riseo_production_database.sql`**: Full MySQL database dump containing all seeded tables, settings, roles, permissions, blog articles, services, and default admin user.
3. **`.env.production`**: Pre-configured environment file with the correct application key (`APP_KEY`) and production settings.
4. **`.htaccess`**: Dual configuration (root and `/public`) to guarantee smooth routing on Hostinger LiteSpeed/Apache servers.

---

## Step 1: Create Database on Hostinger
1. Log in to **Hostinger hPanel** (https://hpanel.hostinger.com).
2. Go to **Databases** → **MySQL Databases**.
3. Create a new database:
   - **Database Name**: e.g., `u123456789_riseo`
   - **Username**: e.g., `u123456789_admin`
   - **Password**: Choose a secure password.
4. Note down the Database Name, Username, and Password.
5. Next to your new database, click **Enter phpMyAdmin**.
6. In phpMyAdmin, click the **Import** tab at the top.
7. Click **Choose File**, select `riseo_production_database.sql`, and click **Import** at the bottom.
   *(All tables, admin user, settings, and site content are now imported!)*

---

## Step 2: Upload Files to Hostinger
1. In hPanel, go to **Websites** → **Manage** → **File Manager** (Files → File Manager).
2. Open the `public_html` directory.
3. Click the **Upload** button (top right), choose **File**, and upload `riseo-solutions-deployment.zip`.
4. Right-click `riseo-solutions-deployment.zip` and select **Extract**.
5. Extract all files directly into `public_html`.
   *(Once extracted, you can safely delete the `.zip` file from the server to save disk space).*

---

## Step 3: Configure `.env` on Hostinger
1. In Hostinger File Manager inside `public_html`, find `.env.production`.
2. Rename it to **`.env`** (make sure the leading dot is there).
3. Open `.env` to edit and update your database credentials and website domain:
   ```env
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_hostinger_database_name
   DB_USERNAME=your_hostinger_database_user
   DB_PASSWORD=your_hostinger_database_password
   ```
4. Click **Save**.

---

## Step 4: Verify PHP Version & Permissions
1. In hPanel, go to **Advanced** → **PHP Configuration**:
   - Ensure the PHP version is set to **PHP 8.2** or **PHP 8.3**.
2. In File Manager:
   - Ensure `storage` and `bootstrap/cache` permissions are set to **775** (or **755**).

---

## Step 5: Admin Login Credentials
Your site is now live! You can access the backend administration portal at:
- **Admin URL**: `https://yourdomain.com/admin/login`
- **Default Email**: `admin@riseosolutions.com`
- **Default Password**: `RiseO#2026Secure!`

*(After logging in, update your password under Admin Profile for security).*

