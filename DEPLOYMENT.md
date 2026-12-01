# Divine Astrology — Deployment & Live Database Setup Guide

## 1. Local XAMPP Setup (Windows)

1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` and create an empty database named `divine_astrology`.
3. Verify `.env` has your local MySQL details and `INSTALLATION_SECRET`:
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=divine_astrology
   DB_USERNAME=root
   DB_PASSWORD=

   FILESYSTEM_DISK=public
   INSTALLATION_SECRET=change-this-to-a-strong-random-secret-before-deploy
   ```
4. Start the Laravel server (`php artisan serve`) and visit **`http://127.0.0.1:8000/setup`**, enter `INSTALLATION_SECRET`, and click **Install Database & Seed Store**.
   * Alternatively, via CLI: `php artisan migrate --seed && php artisan storage:link`.

---

## 2. Live cPanel Shared Hosting Deployment

1. **Create Empty MySQL Database & User in cPanel**:
   * Open **MySQL Databases** in cPanel.
   * Create a database (e.g., `cpaneluser_divine`).
   * Create a database user with a strong password and assign **ALL PRIVILEGES** to that database.
2. **Prepare PHP Dependencies (Pure Laravel PHP — No Node.js / `node_modules` Required)**:
   * Static CSS (`public/css/app.css`) and JS (`public/js/app.js`, `public/js/alpine.min.js`, `public/js/lucide.min.js`) are already bundled in `public/`.
   * If installing fresh vendor dependencies locally before zipping:
     ```bash
     composer install --no-dev --optimize-autoloader
     ```
3. **Upload Project & Point Document Root**:
   * Upload the project outside `public_html` (e.g., `/home/cpaneluser/divine-astrology`) and point your domain's **Document Root** to `/home/cpaneluser/divine-astrology/public` (recommended).
   * Ensure `storage/` and `bootstrap/cache/` are writable (`755` or `775`).
4. **Configure Production `.env`**:
   ```env
   APP_NAME="Divine Astrology"
   APP_ENV=production
   APP_KEY=base64:YOUR_GENERATED_KEY
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cpaneluser_divine
   DB_USERNAME=cpaneluser_dbuser
   DB_PASSWORD=YOUR_STRONG_DB_PASSWORD

   FILESYSTEM_DISK=public
   INSTALLATION_SECRET=PUT_A_LONG_RANDOM_SECRET_HERE
   ```
5. **Run One-Time Browser Database Installer**:
   * Open **`https://yourdomain.com/setup`** in your browser.
   * Confirm all environment checks show **OK / Connected**.
   * Enter your `INSTALLATION_SECRET`, optionally customize your Super Admin email & password, and click **Install Database & Seed Store**.
   * Once complete, `storage/app/installed.lock` is created and `/setup` permanently returns `404`.
6. **If `symlink()` is disabled on cPanel**:
   * Create a symlink via cPanel Terminal (`ln -s /home/cpaneluser/divine-astrology/storage/app/public /home/cpaneluser/divine-astrology/public/storage`).

---

## 3. VPS / Ubuntu Deployment (Nginx + PHP-FPM + MySQL)

1. Point Nginx `root` to `/var/www/divine-astrology/public` with `try_files $uri $uri/ /index.php?$query_string;`.
2. Create the empty MySQL database & user, set `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `INSTALLATION_SECRET=...`).
3. Set ownership:
   ```bash
   sudo chown -R www-data:www-data storage bootstrap/cache
   ```
4. Open **`https://yourdomain.com/setup`** once to run migrations and idempotent seeders.
5. Warm production caches:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 4. Default Admin Access (Change Immediately After Login)

* **Admin Login URL**: `/admin/login`
* **Default Seeded Email**: `admin@divineastrology.com` (or the email you entered during `/setup`)
* **Default Seeded Password**: `Divine@12345` (if left blank during `/setup`)
