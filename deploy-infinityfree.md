# Deploy to InfinityFree - Complete Guide

## Prerequisites
- InfinityFree account created
- Local project is ready (build completed)

---

## Step 1: Build Project Locally

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Cache Laravel for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

## Step 2: Create Database on InfinityFree

1. Login to InfinityFree control panel
2. Go to **MySQL Databases**
3. Create new database:
   - Database name: `your_name_brand`
   - Username: `your_name_admin`
   - Password: Generate strong password
4. **Note these credentials!**

---

## Step 3: Export Local Database

```bash
# Using phpMyAdmin (localhost)
# OR command line:
mysqldump -u root -p brand > database.sql
```

---

## Step 4: Update .env for InfinityFree

Edit `.env` file:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=sql309.infinityfree.com
DB_PORT=3306
DB_DATABASE=your_name_brand
DB_USERNAME=your_name_admin
DB_PASSWORD=your_password_here

SESSION_DOMAIN=yourdomain.com
```

---

## Step 5: Upload via FTP

1. Get FTP credentials from InfinityFree panel (FTP Accounts)
2. Use FileZilla or any FTP client
3. Upload entire project to `/htdocs/` folder

**Important:** Ensure these folders have write permissions:
- `/storage` - 755
- `/bootstrap/cache` - 755

---

## Step 6: Import Database

1. Go to InfinityFree phpMyAdmin
2. Select your database
3. Import `database.sql`

---

## Step 7: Fix Public Index Path

If files are in `/htdocs/` directly (not `/htdocs/public/`):

Edit `public/index.php`:
```php
// OLD
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// InfinityFree (if uploading entire Laravel to htdocs)
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

Actually, for InfinityFree it's recommended to upload to htdocs and keep Laravel structure:
- Upload entire `/` folder to `/htdocs/`
- But you'll need to modify index.php to look up one directory

---

## Step 8: Enable HTTPS

1. In InfinityFree panel → **HTTPS/SSL**
2. Enable free SSL for your domain
3. Wait 5-10 minutes

---

## Step 9: Verify Installation

1. Visit `https://yourdomain.com`
2. Check if page loads
3. Test login/registration

---

## Troubleshooting

### White Screen / 500 Error
- Check `storage/logs/` for errors
- Ensure `.env` is correct
- Ensure database credentials are right

### Database Connection Error
- Verify DB_HOST is `sql309.infinityfree.com` (check panel)
- Verify database name, username, password

### Images Not Loading
- Run: `php artisan storage:link`
- On InfinityFree: may need manual symlink or copy files

### Session Issues
- Clear `storage/framework/sessions/`
- Ensure SESSION_DOMAIN is set correctly

---

## Security Checklist (Already Done)

- [x] .htaccess blocks .env access
- [x] .htaccess blocks storage/logs access
- [x] APP_DEBUG=false
- [x] APP_ENV=production
- [x] LOG_LEVEL=warning

---

## Post-Deployment Commands (Not needed on InfinityFree)

These would run on normal hosting but NOT on InfinityFree (no SSH):
- `php artisan migrate` - Run manually via database
- `php artisan cache:clear` - Clear via code

---

## Need Help?

If deployment fails, check:
1. InfinityFree error logs (in panel)
2. Laravel logs at `storage/logs/`
3. Database connection details
