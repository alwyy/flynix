# Flynix - Hosting Setup Guide

This guide will help you deploy your Flynix application to a hosting environment that doesn't support `.htaccess` files.

## 📋 Pre-Deployment Checklist

### 1. Database Setup
- [ ] Create a MySQL database on your hosting control panel (cPanel/Plesk/etc.)
- [ ] Note down the database credentials:
  - Database Host (usually `localhost` or `127.0.0.1`)
  - Database Name
  - Database Username
  - Database Password

### 2. Import Database
- [ ] Access phpMyAdmin on your hosting
- [ ] Select your database
- [ ] Click "Import" tab
- [ ] Upload `database/database.sql`
- [ ] Click "Go" to import

## 🔧 Configuration Steps

### Step 1: Update Database Configuration

Open `includes/config.php` and update these lines with your hosting credentials:

```php
define('DB_HOST', 'your_hosting_db_host');     // e.g., 'localhost' or '127.0.0.1'
define('DB_USER', 'your_hosting_db_username'); // Your database username
define('DB_PASS', 'your_hosting_db_password'); // Your database password
define('DB_NAME', 'your_hosting_db_name');     // Your database name
```

**Alternative:** You can use the `includes/config_hosting.php` template:
1. Copy `includes/config_hosting.php`
2. Update the database credentials
3. Rename it to replace `includes/config.php`

### Step 2: Handle index.php Redirect

Since your hosting doesn't support `.htaccess`, the `index.html` file will automatically redirect to `index.php`:

✅ **Already created:** `index.html` with automatic redirect to `index.php`

This ensures visitors are directed to the correct PHP file.

## 📤 Upload Files

### Using FTP/SFTP:
1. Connect to your hosting via FTP client (FileZilla, WinSCP, etc.)
2. Upload all files to your `public_html` or `www` directory
3. Ensure file permissions are correct (usually 644 for files, 755 for directories)

### Using File Manager:
1. Compress your project folder as `.zip`
2. Upload via hosting control panel File Manager
3. Extract in `public_html` or `www` directory

## 🔒 Security Recommendations

### 1. Protect Sensitive Files

If your hosting uses **Nginx**, ask your hosting provider to add this to your Nginx configuration:

```nginx
location ~ \.(sql|db|sqlite)$ {
    deny all;
}

location ~ /includes/.*\.php$ {
    deny all;
}

location ~ /database/ {
    deny all;
}
```

### 2. Move Database File

For extra security, move `database/database.sql` outside the web root or delete it after importing.

### 3. Enable Error Logging

In production, disable error display and enable logging. Add to your PHP files:

```php
// At the top of includes/config.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

## 🧪 Testing

After deployment:

1. ✅ Visit your domain (should load `index.php`)
2. ✅ Test user registration
3. ✅ Test user login
4. ✅ Test product catalog
5. ✅ Test shopping cart
6. ✅ Test checkout process
7. ✅ Test admin panel login

## ❓ Troubleshooting

### Database Connection Errors

**Error:** `Connection failed: SQLSTATE[HY000] [2002]`

**Solutions:**
1. Try changing `DB_HOST` from `localhost` to `127.0.0.1` (or vice versa)
2. Verify database credentials are correct
3. Check if MySQL service is running
4. Contact hosting support for correct database host

### index.php Not Loading

**Solutions:**
1. Ensure `index.html` exists and contains the redirect code
2. Check file permissions (should be 644)
3. Clear browser cache
4. Try accessing `yourdomain.com/index.php` directly

### Images Not Displaying

**Solutions:**
1. Check `images/` folder permissions (should be 755)
2. Verify image paths in database
3. Ensure images were uploaded correctly

### Admin Panel Not Working

**Solutions:**
1. Check `admin/` folder permissions
2. Verify admin user exists in database
3. Test database connection

## 📞 Support

If you encounter issues:
1. Check hosting error logs
2. Enable PHP error display temporarily for debugging
3. Contact your hosting provider's support
4. Verify PHP version compatibility (PHP 7.4+ recommended)

## 🎉 Success!

Once everything is working:
- [ ] Test all features thoroughly
- [ ] Disable error display
- [ ] Enable error logging
- [ ] Set up regular database backups
- [ ] Monitor site performance

---

**Note:** This guide assumes standard shared hosting. For VPS or dedicated servers, you may have more control over server configuration.
