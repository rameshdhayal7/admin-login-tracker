<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# API Documentation

This document describes the programmatic API for the Magento 2 Admin Login History module.

## Overview

The module provides a repository pattern for accessing login history data. All methods are available through dependency injection.

---

## LoginHistoryRepository

Main repository class for querying and managing login history.

**Class:** `Ramesh\AdminLoginHistory\Model\LoginHistoryRepository`

### Injection

```php
<?php
public function __construct(
    \Ramesh\AdminLoginHistory\Model\LoginHistoryRepository $loginHistoryRepository
) {
    $this->loginHistoryRepository = $loginHistoryRepository;
}
```

---

## Methods

### getById($id)

Get a single login history record by ID.

**Parameters:**
- `$id` (int) - Login history record ID

**Returns:** `LoginHistory` model

**Throws:** `Magento\Framework\Exception\NoSuchEntityException` if not found

**Example:**
```php
try {
    $record = $this->loginHistoryRepository->getById(123);
    echo $record->getUsername(); // 'admin'
    echo $record->getIpAddress(); // '192.168.1.1'
} catch (\Exception $e) {
    echo "Record not found";
}
```

---

### getFailedAttemptsForUser($username, $minutes = 30)

Count failed login attempts for a user within a time window.

**Parameters:**
- `$username` (string) - Admin username
- `$minutes` (int, default: 30) - Time window in minutes

**Returns:** int - Number of failed attempts

**Example:**
```php
$failedCount = $this->loginHistoryRepository->getFailedAttemptsForUser('admin', 30);
if ($failedCount >= 5) {
    // Potential brute-force attack
}
```

---

### getLoginsForUser($username, $limit = 100)

Get all login history for a specific user.

**Parameters:**
- `$username` (string) - Admin username
- `$limit` (int, default: 100) - Maximum records to return

**Returns:** `Collection` - All logins ordered by time (DESC)

**Example:**
```php
$logins = $this->loginHistoryRepository->getLoginsForUser('admin', 50);
foreach ($logins as $login) {
    echo $login->getLoginTime() . " - " . $login->getStatus() . "\n";
}
```

---

### getFailedLoginsForUser($username, $limit = 50)

Get all failed login attempts for a user.

**Parameters:**
- `$username` (string) - Admin username
- `$limit` (int, default: 50) - Maximum records

**Returns:** `Collection` - Failed logins only, ordered by time (DESC)

**Example:**
```php
$failed = $this->loginHistoryRepository->getFailedLoginsForUser('admin');
$lastFailure = $failed->getFirstItem();
echo "Last failed attempt: " . $lastFailure->getLoginTime();
```

---

### getAllFailedLogins($limit = 100)

Get all failed login attempts across all users.

**Parameters:**
- `$limit` (int, default: 100) - Maximum records

**Returns:** `Collection` - All failed logins ordered by time (DESC)

**Example:**
```php
$allFailed = $this->loginHistoryRepository->getAllFailedLogins(1000);
foreach ($allFailed as $login) {
    echo $login->getUsername() . " failed from " . $login->getIpAddress() . "\n";
}
```

---

### getLoginsByIp($ipAddress, $limit = 100)

Get all login attempts from a specific IP address.

**Parameters:**
- `$ipAddress` (string) - IP address (IPv4 or IPv6)
- `$limit` (int, default: 100) - Maximum records

**Returns:** `Collection` - Logins from that IP, ordered by time (DESC)

**Example:**
```php
$ipLogins = $this->loginHistoryRepository->getLoginsByIp('192.168.1.100');
echo "Total logins from this IP: " . $ipLogins->getSize();
```

---

### getLoginsByDateRange($fromDate, $toDate, $limit = 100)

Get login attempts within a date range.

**Parameters:**
- `$fromDate` (string) - Start date in format 'Y-m-d H:i:s'
- `$toDate` (string) - End date in format 'Y-m-d H:i:s'
- `$limit` (int, default: 100) - Maximum records

**Returns:** `Collection` - Logins within range, ordered by time (DESC)

**Example:**
```php
$start = '2024-01-01 00:00:00';
$end = '2024-01-31 23:59:59';
$monthLogins = $this->loginHistoryRepository->getLoginsByDateRange($start, $end, 1000);
echo "January logins: " . $monthLogins->getSize();
```

---

### isBruteForceAttack($username, $failedAttempts = 5, $minutes = 30)

Check if a brute-force attack is happening for a user.

**Parameters:**
- `$username` (string) - Admin username
- `$failedAttempts` (int, default: 5) - Threshold for triggering alert
- `$minutes` (int, default: 30) - Time window in minutes

**Returns:** bool - True if attack detected, False otherwise

**Example:**
```php
if ($this->loginHistoryRepository->isBruteForceAttack('admin', 10, 15)) {
    // 10+ failed attempts in last 15 minutes
    $this->lockoutUser('admin');
    $this->notifySecurityTeam();
}
```

---

### getStatistics()

Get overall login statistics.

**Parameters:** None

**Returns:** array with keys:
- `total_logins` (int) - Total login attempts
- `successful_logins` (int) - Successful attempts
- `failed_logins` (int) - Failed attempts
- `unique_users` (int) - Number of unique users
- `unique_ips` (int) - Number of unique IP addresses

**Example:**
```php
$stats = $this->loginHistoryRepository->getStatistics();
echo "Success rate: " . 
    ($stats['successful_logins'] / $stats['total_logins'] * 100) . "%";
```

---

### save(LoginHistory $loginHistory)

Save/update a login history record.

**Parameters:**
- `$loginHistory` - LoginHistory model instance

**Returns:** `LoginHistory` - The saved model

**Example:**
```php
$record = $this->loginHistoryFactory->create();
$record->setUsername('admin')
    ->setIpAddress('192.168.1.1')
    ->setStatus('success')
    ->setLoginTime(now());

$saved = $this->loginHistoryRepository->save($record);
echo "Saved with ID: " . $saved->getId();
```

---

### delete(LoginHistory $loginHistory)

Delete a login history record.

**Parameters:**
- `$loginHistory` - LoginHistory model instance

**Returns:** bool - True on success, False otherwise

**Example:**
```php
$record = $this->loginHistoryRepository->getById(123);
$this->loginHistoryRepository->delete($record);
echo "Record deleted";
```

---

## LoginHistory Model

Individual login record model.

**Class:** `Ramesh\AdminLoginHistory\Model\LoginHistory`

### Properties/Getters

| Method | Type | Description |
|--------|------|-------------|
| `getId()` | int | Record ID |
| `getUsername()` | string | Admin username |
| `getIpAddress()` | string | Client IP address |
| `getUserAgent()` | string | Browser user agent |
| `getStatus()` | string | 'success' or 'failed' |
| `getFailureReason()` | string | Reason for failed login |
| `getLoginTime()` | string | Timestamp (UTC) |

### Setters

All properties have corresponding setters:
- `setUsername($username)`
- `setIpAddress($ipAddress)`
- `setUserAgent($userAgent)`
- `setStatus($status)`
- `setFailureReason($reason)`
- `setLoginTime($loginTime)`

**Example:**
```php
$model = $this->loginHistoryFactory->create();
$model->setUsername('testuser')
    ->setIpAddress('192.168.1.1')
    ->setUserAgent('Mozilla/5.0...')
    ->setStatus('success')
    ->setLoginTime('2024-01-15 10:30:00')
    ->save();
```

---

## Collection Methods

All getter methods return a `Collection` object with additional methods:

### Collection Methods

**Count records:**
```php
$count = $collection->getSize();
```

**Get first item:**
```php
$firstItem = $collection->getFirstItem();
```

**Iterate:**
```php
foreach ($collection as $item) {
    // Process item
}
```

**Add filters:**
```php
$collection->addFieldToFilter('username', 'admin');
```

**Sort:**
```php
$collection->setOrder('login_time', 'DESC');
```

**Limit:**
```php
$collection->setPageSize(50);
```

---

## Events

### admin_user_login_success

Fired after successful admin login is logged.

**Event data:**
- `user` - The user object
- `login_history` - The LoginHistory model

**Example observer:**
```php
<?php
public function execute(\Magento\Framework\Event\Observer $observer)
{
    $user = $observer->getEvent()->getUser();
    $loginHistory = $observer->getEvent()->getLoginHistory();
    
    // Your custom logic
}
```

### admin_user_login_failed

Fired after failed admin login is logged.

**Event data:**
- `username` - The attempted username
- `exception` - The exception that occurred
- `login_history` - The LoginHistory model

---

## CLI Commands

### View Login History

```bash
php bin/magento admin:login-history:view [OPTIONS]
```

**Options:**
- `--username (-u)` - Filter by username
- `--status (-s)` - Filter by status (success/failed)
- `--limit (-l)` - Limit records (default: 20)

**Examples:**
```bash
# View last 50 failed attempts
php bin/magento admin:login-history:view --status failed --limit 50

# View all logins for admin user
php bin/magento admin:login-history:view --username admin --limit 100
```

---

## Database Schema

**Table:** `ramesh_admin_login_history`

| Column | Type | Nullable | Key | Description |
|--------|------|----------|-----|-------------|
| `id` | int(10) | NO | PRI | Primary key |
| `username` | varchar(255) | NO | MUL | Admin username |
| `ip_address` | varchar(45) | YES | | Client IP |
| `user_agent` | varchar(500) | YES | | Browser info |
| `status` | varchar(20) | NO | MUL | success/failed |
| `failure_reason` | text | YES | | Error message |
| `login_time` | timestamp | NO | MUL | UTC timestamp |

---

## Usage Examples

### Example 1: Security Alert System

```php
<?php
class SecurityMonitor
{
    public function __construct(
        \Ramesh\AdminLoginHistory\Model\LoginHistoryRepository $repo
    ) {
        $this->repo = $repo;
    }

    public function checkSecurityThreats()
    {
        $stats = $this->repo->getStatistics();
        
        // Alert on high failed rate
        $failureRate = $stats['failed_logins'] / $stats['total_logins'];
        if ($failureRate > 0.3) {
            $this->alertSecurityTeam('High failure rate detected');
        }

        // Check for brute force per user
        $allUsers = $this->getAllAdminUsers();
        foreach ($allUsers as $user) {
            if ($this->repo->isBruteForceAttack($user->getUsername(), 5, 15)) {
                $this->lockoutUser($user);
            }
        }
    }
}
```

### Example 2: Compliance Audit Report

```php
<?php
public function generateAuditReport($startDate, $endDate)
{
    $logins = $this->repo->getLoginsByDateRange($startDate, $endDate, 10000);
    
    $report = [
        'period' => "$startDate to $endDate",
        'total_attempts' => $logins->getSize(),
        'by_user' => [],
        'by_ip' => []
    ];

    foreach ($logins as $login) {
        $user = $login->getUsername();
        if (!isset($report['by_user'][$user])) {
            $report['by_user'][$user] = ['success' => 0, 'failed' => 0];
        }
        $report['by_user'][$user][$login->getStatus()]++;
    }

    return $report;
}
```

---

## Support

For API questions or issues:
- 📧 Email: rameshdhayal786@gmail.com
- 🐙 GitHub Issues: Create an issue with [API] tag
