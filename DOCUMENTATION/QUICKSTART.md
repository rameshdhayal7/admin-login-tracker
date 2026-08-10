<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# Quick Start Guide

## Installation (30 seconds)

```bash
composer require ramesh/admin-login-history
php bin/magento setup:upgrade
php bin/magento cache:clean
```

Done! Navigate to **System → Login History** in admin.

---

## Common Tasks

### 1. View Login History in Admin Panel

1. Go to **System → Other Settings → Login History**
2. See all login attempts with details (IP, user agent, timestamp, status)
3. Use filters to search by username, status, date range

### 2. Check for Brute-Force Attempts

1. Filter by **Status = Failed**
2. Sort by **Login Date/Time** (descending)
3. Look for same username/IP with multiple failures in short time window

**Example:** 10+ failed attempts from IP 192.168.1.100 for user "admin" in 5 minutes = potential attack

### 3. View Login History from CLI

```bash
# View last 20 logins
php bin/magento admin:login-history:view

# View logins for specific user
php bin/magento admin:login-history:view --username admin

# View only failed logins
php bin/magento admin:login-history:view --status failed

# View last 100 records
php bin/magento admin:login-history:view --limit 100
```

### 4. Use the API in Custom Code

```php
<?php
// Inject the repository
protected $loginHistoryRepository;

public function __construct(
    \Ramesh\AdminLoginHistory\Model\LoginHistoryRepository $loginHistoryRepository
) {
    $this->loginHistoryRepository = $loginHistoryRepository;
}

// Check for brute-force attack
if ($this->loginHistoryRepository->isBruteForceAttack('admin', 5, 30)) {
    // Alert: 5+ failed attempts in last 30 minutes
    $this->alertSecurity('Brute-force attack detected for admin user');
}

// Get login statistics
$stats = $this->loginHistoryRepository->getStatistics();
echo "Total logins: " . $stats['total_logins'];

// Get failed logins for user
$failedLogins = $this->loginHistoryRepository->getFailedLoginsForUser('admin');
foreach ($failedLogins as $login) {
    echo "Failed login from " . $login->getIpAddress();
}
```

### 5. Query Logins by Date Range

```php
<?php
$repository = \Magento\Framework\App\ObjectManager::getInstance()
    ->get(\Ramesh\AdminLoginHistory\Model\LoginHistoryRepository::class);

$fromDate = '2024-01-01 00:00:00';
$toDate = '2024-01-31 23:59:59';

$logins = $repository->getLoginsByDateRange($fromDate, $toDate);
```

### 6. Export Data from Database

```sql
-- All logins today
SELECT * FROM ramesh_admin_login_history 
WHERE DATE(login_time) = CURDATE()
ORDER BY login_time DESC;

-- Failed logins for last 24 hours
SELECT * FROM ramesh_admin_login_history 
WHERE status = 'failed' 
AND login_time >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY login_time DESC;

-- Logins from specific IP
SELECT * FROM ramesh_admin_login_history 
WHERE ip_address = '192.168.1.100'
ORDER BY login_time DESC;

-- Count failed attempts per user (last 30 minutes)
SELECT username, COUNT(*) as failed_count 
FROM ramesh_admin_login_history 
WHERE status = 'failed' 
AND login_time >= DATE_SUB(NOW(), INTERVAL 30 MINUTE)
GROUP BY username 
ORDER BY failed_count DESC;
```

### 7. Set Up Email Alerts (Custom Extension)

Create a custom observer to send alerts on failed login:

```php
<?php
// your-module/Observer/AlertOnFailedLogin.php
namespace YourVendor\YourModule\Observer;

use Magento\Framework\Event\ObserverInterface;
use Ramesh\AdminLoginHistory\Model\LoginHistoryRepository;

class AlertOnFailedLogin implements ObserverInterface
{
    public function __construct(
        LoginHistoryRepository $repository,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder
    ) {
        $this->repository = $repository;
        $this->transportBuilder = $transportBuilder;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $username = $observer->getEvent()->getUserName();
        
        // Check if brute force happening
        if ($this->repository->isBruteForceAttack($username)) {
            // Send alert email
            $this->sendSecurityAlert($username);
        }
    }

    private function sendSecurityAlert($username)
    {
        // Send email to security team
    }
}
```

### 8. Scheduled Cleanup (Old Records)

Add to `etc/crontab.xml`:

```xml
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:module:Magento_Cron:etc/crontab.xsd">
    <group id="default">
        <job name="admin_login_history_cleanup" instance="Ramesh\AdminLoginHistory\Cron\CleanupOldRecords"
             method="execute">
            <schedule>0 2 * * *</schedule>
        </job>
    </group>
</config>
```

---

## Common Questions

### Q: How far back does it track?
**A:** Indefinitely, until manually deleted. We recommend keeping 90 days for performance.

### Q: Can I export the data?
**A:** Yes, query the database directly or use the grid's built-in export (if enabled).

### Q: Does it slow down login?
**A:** No, it logs asynchronously via observers. Minimal performance impact.

### Q: Can I use this on shared hosting?
**A:** Yes, as long as you have CLI access for `bin/magento` commands.

### Q: What about GDPR compliance?
**A:** You may need to delete user records on request. Keep track of data retention policies.

---

## Getting Help

- 📖 Full documentation: [README.md](README.md)
- 🚀 Installation details: [INSTALLATION.md](INSTALLATION.md)
- 📋 Changelog: [CHANGELOG.md](CHANGELOG.md)
- 💬 Issues: Create on GitHub
- 📧 Email: rameshdhayal786@gmail.com

---

**Ready to track admin logins? Install now!**
