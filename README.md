<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# Magento 2 Admin Login History

![Magento 2.4+](https://img.shields.io/badge/Magento-2.4%2B-blue)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-brightgreen)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)

A **security-focused** Magento 2 extension that logs all admin login attempts (both successful and failed) with detailed information including IP addresses, user agents, and timestamps.

## Features

✅ **Complete Login Tracking** - Logs all admin login attempts (success & failed)  
✅ **IP Address Detection** - Captures client IP (supports CloudFlare, proxies)  
✅ **User Agent Logging** - Records browser & device information  
✅ **Failure Reasons** - Logs why login attempts failed  
✅ **Admin Grid** - Filterable, sortable grid view in admin panel  
✅ **Brute-Force Detection Ready** - Track failed login attempts per user  
✅ **Security Audit Trail** - Helps identify unauthorized access attempts  
✅ **Zero Dependencies** - Uses only Magento 2 core framework  

## Why Use This Module?

Security auditing is critical for enterprise Magento 2 stores. This module provides:

- **Compliance** - Maintain audit logs for security investigations
- **Threat Detection** - Identify brute-force attacks by tracking failed attempts
- **User Accountability** - Know exactly who logged in, when, and from where
- **Incident Response** - Historical data for security incidents
- **Admin Oversight** - Monitor admin activity in real-time

This is built on actual security audit experience from enterprise deployments at **Schneider Electric** and **Canon**.

## Installation

### Via Composer (Recommended)

```bash
composer require ramesh/admin-login-history
```

### Manual Installation

1. Create the directory structure:
```bash
mkdir -p app/code/Ramesh/AdminLoginHistory
```

2. Clone/download the module into that directory

3. Run setup commands:
```bash
php bin/magento setup:upgrade
php bin/magento cache:clean
```

## Usage

### Access the Admin Grid

1. Navigate to **System → Other Settings → Login History** in the Magento admin panel
2. View all login attempts with the following details:
   - **ID** - Record ID
   - **Username** - Admin user who attempted login
   - **IP Address** - Client IP (respects proxies & CloudFlare)
   - **User Agent** - Browser/device information
   - **Status** - Success or Failed
   - **Failure Reason** - Why login failed (if applicable)
   - **Login Date/Time** - Exact timestamp in UTC

### Filtering & Search

The grid supports filtering by:
- **Username** - Find all logins for a specific user
- **Status** - Filter by success or failed attempts
- **IP Address** - Find all logins from a specific IP
- **Date Range** - Use the date picker to narrow by time

### Detecting Brute-Force Attempts

1. Filter by **Status = Failed**
2. Sort by **Login Date/Time** (descending)
3. Look for multiple failed attempts from the same IP/username in short time windows

Example scenario:
- Username: `admin` with 10+ failed attempts in 5 minutes = potential brute-force attack

## Database Schema

The module creates a single table: `ramesh_admin_login_history`

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key |
| `username` | VARCHAR(255) | Admin username |
| `ip_address` | VARCHAR(45) | Client IP address |
| `user_agent` | VARCHAR(500) | Browser user agent |
| `status` | VARCHAR(20) | 'success' or 'failed' |
| `failure_reason` | TEXT | Reason for failed login |
| `login_time` | TIMESTAMP | UTC timestamp of login attempt |

Indexes on: `username`, `status`, `login_time` (for fast filtering)

## Extension Points

The module is built for extensibility:

### Add Custom Filters to the Grid

Extend `Block/Adminhtml/LoginHistory/Grid.php`:

```php
protected function _prepareColumns()
{
    parent::_prepareColumns();
    
    // Add your custom column
    $this->addColumn('custom_field', [
        'header' => __('Custom Field'),
        'index' => 'custom_field',
        'type' => 'text',
    ]);
}
```

### Add Custom Observers

Listen to login events and add your own logic:

```xml
<!-- etc/events.xml -->
<event name="admin_user_login_success">
    <observer name="my_custom_observer" 
              instance="Vendor\Module\Observer\MyObserver" />
</event>
```

### Query Login History Programmatically

```php
<?php
$collectionFactory = $this->collectionFactory;
$collection = $collectionFactory->create()
    ->addStatusFilter('failed')
    ->addUsernameFilter('admin')
    ->getItems();

foreach ($collection as $item) {
    echo $item->getUsername() . " from " . $item->getIpAddress();
}
```

## Configuration

### Permissions

By default, only users with the **System > Admin Activity > View Login History** permission can access this module.

To grant access to a custom role:
1. Go to **System → Permissions → User Roles**
2. Edit the role
3. Expand **System** and enable **Admin Activity → View Login History**

### Data Retention

The module logs all login attempts indefinitely. For large-scale deployments, you may want to add a cron job to archive old records:

```php
// Example: Delete records older than 90 days
$collection = $this->collectionFactory->create();
$collection->addFieldToFilter('login_time', [
    'lt' => new \DateTime('-90 days')
]);
foreach ($collection as $item) {
    $item->delete();
}
```

## API Usage (for integrations)

Query login history programmatically:

```php
<?php
// Get failed attempts for a user in the last 30 minutes
$failedAttempts = $collection->getFailedAttemptsForUser('admin', 30);

if ($failedAttempts > 5) {
    // Alert or trigger lockout
    $this->alertService->notifySecurityTeam($failedAttempts);
}
```

## Security Considerations

⚠️ **Important Notes:**

1. **Log Files** - This module logs raw IP addresses and user agents. Ensure `var/` directory is protected from public access (.htaccess included in stock Magento)

2. **PII Sensitivity** - Do NOT share login history reports containing user data with untrusted parties

3. **Cleanup Policy** - Consider implementing a data retention policy to delete old records periodically

4. **Access Control** - Restrict access to this module to security/admin teams only

## Compatibility

| Magento Version | Status |
|-----------------|--------|
| 2.4.0 - 2.4.7 | ✅ Fully Supported |
| 2.3.x | ⚠️ May work (untested) |
| Adobe Commerce 2024 | ✅ Supported |

| PHP Version | Status |
|-------------|--------|
| 7.4 | ✅ Supported |
| 8.0 | ✅ Supported |
| 8.1 | ✅ Supported |
| 8.2 | ✅ Supported |
| 8.3 | ✅ Supported |

## Testing

### Manual Testing

1. Install the module
2. Log in to admin with a valid account → Check if login is logged as "success"
3. Try logging in with wrong password → Check if logged as "failed"
4. Navigate to **System → Login History** → Verify records appear

### Query Database

```sql
SELECT * FROM ramesh_admin_login_history 
ORDER BY login_time DESC 
LIMIT 10;
```

## Troubleshooting

### Grid not showing in admin menu

```bash
php bin/magento cache:clean
php bin/magento cache:flush
```

### Permission denied error

Check user role has **System > Admin Activity > View Login History** ACL permission

### Login records not saving

1. Check MySQL error logs: `var/log/system.log`
2. Verify table exists: `SHOW TABLES LIKE '%login_history%';`
3. Check observer is triggered: `grep "admin_user_login" var/log/debug.log`

## Contributing

Found a bug? Have a feature request? Open an issue on GitHub!

## License

This module is released under the MIT License. See `LICENSE.md` for details.

## Support

For issues, questions, or feature requests:

- 📧 Email: rameshdhayal786@gmail.com
- 💼 LinkedIn: [linkedin.com/in/ramesh-dhayal-199a3811a](https://linkedin.com/in/ramesh-dhayal-199a3811a)
- 🐙 GitHub: [@ramesh-dhayal](https://github.com/rameshdhayal7)

## Changelog

### v1.0.0 (2026)
- Initial release
- Admin login success/failure logging
- IP detection with proxy support
- Admin grid with filtering
- ACL permissions

---

**Built with ❤️ by a Senior Magento 2 Engineer**

Real-world security auditing experience from enterprise deployments.
