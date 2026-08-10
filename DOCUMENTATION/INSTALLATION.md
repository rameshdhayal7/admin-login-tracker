<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# Installation Guide - Admin Login History Module

## Prerequisites

- Magento 2.4.0 or higher
- PHP 7.4 or higher
- Composer (for package management)
- SSH/CLI access to your server
- MySQL database

## Installation Methods

### Method 1: Installation via Composer (Recommended)

This is the easiest and most reliable method.

#### Step 1: Add the module via Composer

```bash
cd /path/to/magento
composer require ramesh/admin-login-history
```

#### Step 2: Enable the module

```bash
php bin/magento module:enable Ramesh_AdminLoginHistory
```

#### Step 3: Run database migrations

```bash
php bin/magento setup:upgrade
```

#### Step 4: Recompile static files (production mode)

```bash
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy en_US -f
```

#### Step 5: Clean cache

```bash
php bin/magento cache:clean
php bin/magento cache:flush
```

**Done!** The module is now installed.

---

### Method 2: Manual Installation

If you don't have Composer access or prefer manual installation:

#### Step 1: Create module directory

```bash
mkdir -p app/code/Ramesh/AdminLoginHistory
```

#### Step 2: Download module files

Download all files from the repository and place them in `app/code/Ramesh/AdminLoginHistory/`

Ensure the directory structure matches:
```
app/code/Ramesh/AdminLoginHistory/
├── Model/
├── Observer/
├── Controller/
├── Block/
├── view/
├── etc/
├── i18n/
├── registration.php
├── composer.json
└── README.md
```

#### Step 3-5: Follow steps from Composer method (from "Enable the module" onwards)

---

## Verification

### Check Module Installation

```bash
php bin/magento module:status Ramesh_AdminLoginHistory
```

**Expected output:**
```
Module is enabled
```

### Verify Database Table

```bash
mysql -u your_user -p your_database -e "SHOW TABLES LIKE '%login_history%';"
```

**Expected output:**
```
Tables_in_your_database (LIKE '%login_history%')
ramesh_admin_login_history
```

### Test in Admin Panel

1. Log in to your Magento admin panel
2. Go to **System → Other Settings → Login History**
3. You should see an empty grid (or populated with recent logins)
4. Try logging out and back in
5. Refresh the Login History page - your new login should appear

---

## Post-Installation Configuration

### Step 1: Set Permissions for Admin Users

By default, only Super Admins can access the Login History.

To grant access to specific roles:

1. Go to **System → Permissions → User Roles**
2. Click **Add New Role**
3. Fill in role details
4. Under **Role Resources**, expand **System** → **Admin Activity**
5. Check **Login History → View**
6. Click **Save Role**

Now assign this role to users who need audit trail access.

### Step 2: Optional - Create a Custom Admin User

Create a dedicated auditor account:

1. Go to **System → Permissions → All Users**
2. Click **Add New User**
3. Fill in username, password, email
4. Assign the role created in Step 1
5. Click **Save User**

### Step 3: Test Access

Log in with a non-admin user (who has the auditor role):
- They should see **System → Login History**
- They should NOT see other System settings

---

## Troubleshooting

### Issue: Module not showing in admin menu

**Solution:**
```bash
php bin/magento cache:clean
php bin/magento cache:flush
php bin/magento setup:upgrade
```

### Issue: "Access Denied" error when accessing Login History

**Solution:**
- Verify your user role has **System > Admin Activity > View Login History** permission
- Go to **System → Permissions → User Roles** and check your role's permissions

### Issue: No login records appearing

**Possible causes:**

1. **Module not enabled:**
   ```bash
   php bin/magento module:status Ramesh_AdminLoginHistory
   ```

2. **Table doesn't exist:**
   ```bash
   mysql -u your_user -p your_database -e "DESCRIBE ramesh_admin_login_history;"
   ```
   If error, run: `php bin/magento setup:upgrade`

3. **Observers not firing:**
   - Check `var/log/system.log` for errors
   - Verify `etc/events.xml` configuration

4. **Database connection issues:**
   - Check `app/etc/env.php` for correct database credentials

### Issue: Error in var/log/system.log

Common error:
```
Error logging admin login success: Call to undefined method...
```

**Solution:**
```bash
php bin/magento setup:di:compile
php bin/magento cache:clean
```

---

## Performance Considerations

### For Large Installations (1M+ login records)

The module creates indexes on:
- `username`
- `status`
- `login_time`

These are optimized for typical filtering operations.

#### Optional: Partition table by date (advanced)

If your table grows very large (100M+ rows), consider partitioning:

```sql
ALTER TABLE ramesh_admin_login_history 
PARTITION BY RANGE(YEAR(login_time)) (
  PARTITION p2022 VALUES LESS THAN (2023),
  PARTITION p2023 VALUES LESS THAN (2024),
  PARTITION p2024 VALUES LESS THAN (2025),
  PARTITION pmax VALUES LESS THAN MAXVALUE
);
```

#### Optional: Archive old data

Create a cron job to archive records older than 90 days:

```php
// app/code/Ramesh/AdminLoginHistory/Cron/ArchiveOldRecords.php
<?php
namespace Ramesh\AdminLoginHistory\Cron;

use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\CollectionFactory;

class ArchiveOldRecords
{
    public function __construct(CollectionFactory $collectionFactory) {}

    public function execute()
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('login_time', [
            'lt' => new \DateTime('-90 days')
        ]);
        
        foreach ($collection as $item) {
            $item->delete();
        }
    }
}
```

---

## Upgrading to Newer Versions

When a new version is released:

### Via Composer

```bash
composer update ramesh/admin-login-history
php bin/magento setup:upgrade
php bin/magento cache:clean
```

### Manual Update

1. Download new files
2. Replace files in `app/code/Ramesh/AdminLoginHistory/`
3. Run:
   ```bash
   php bin/magento setup:upgrade
   php bin/magento cache:clean
   ```

**Note:** The module uses declarative schema, so no breaking changes are expected between versions.

---

## Uninstalling the Module

### Via Composer

```bash
composer remove ramesh/admin-login-history
php bin/magento setup:upgrade
php bin/magento cache:clean
```

### Manual Uninstall

```bash
php bin/magento module:disable Ramesh_AdminLoginHistory
php bin/magento setup:upgrade
php bin/magento cache:clean
rm -rf app/code/Ramesh/AdminLoginHistory
```

**Note:** The database table `ramesh_admin_login_history` will remain. To delete it:

```sql
DROP TABLE ramesh_admin_login_history;
```

---

## Support

For issues or questions:
- 📧 Email: rameshdhayal786@gmail.com
- 📖 GitHub: [ramesh-dhayal/magento2-admin-login-history](https://github.com/ramesh-dhayal)
- 💼 LinkedIn: [Ramesh Dhayal](https://linkedin.com/in/ramesh-dhayal-199a3811a)

---

## Next Steps

After installation:
1. Review login history in admin panel
2. Set up custom roles for audit access
3. Consider adding to your security monitoring workflow
4. Check out the [README.md](README.md) for usage documentation
