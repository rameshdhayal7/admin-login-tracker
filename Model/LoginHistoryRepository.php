<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Model;

use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\CollectionFactory;
use Magento\Framework\Exception\NoSuchEntityException;

class LoginHistoryRepository
{
    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var LoginHistory
     */
    protected $loginHistoryFactory;

    public function __construct(
        CollectionFactory $collectionFactory,
        LoginHistory $loginHistoryFactory
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->loginHistoryFactory = $loginHistoryFactory;
    }

    /**
     * Get login history by ID
     *
     * @param int $id
     * @return LoginHistory
     * @throws NoSuchEntityException
     */
    public function getById($id)
    {
        $loginHistory = $this->loginHistoryFactory->load($id);
        
        if (!$loginHistory->getId()) {
            throw new NoSuchEntityException(__('Login history record not found'));
        }
        
        return $loginHistory;
    }

    /**
     * Get failed login attempts for a user
     *
     * @param string $username
     * @param int $minutes Time window in minutes
     * @return int Number of failed attempts
     */
    public function getFailedAttemptsForUser($username, $minutes = 30)
    {
        return $this->collectionFactory->create()
            ->getFailedAttemptsForUser($username, $minutes);
    }

    /**
     * Get all logins for a user
     *
     * @param string $username
     * @param int $limit
     * @return \Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection
     */
    public function getLoginsForUser($username, $limit = 100)
    {
        $collection = $this->collectionFactory->create();
        $collection->addUsernameFilter($username);
        $collection->setOrder('login_time', 'DESC');
        $collection->setPageSize($limit);
        
        return $collection;
    }

    /**
     * Get failed logins for a user
     *
     * @param string $username
     * @param int $limit
     * @return \Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection
     */
    public function getFailedLoginsForUser($username, $limit = 50)
    {
        $collection = $this->collectionFactory->create();
        $collection->addUsernameFilter($username);
        $collection->addStatusFilter('failed');
        $collection->setOrder('login_time', 'DESC');
        $collection->setPageSize($limit);
        
        return $collection;
    }

    /**
     * Get all failed logins
     *
     * @param int $limit
     * @return \Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection
     */
    public function getAllFailedLogins($limit = 100)
    {
        $collection = $this->collectionFactory->create();
        $collection->addStatusFilter('failed');
        $collection->setOrder('login_time', 'DESC');
        $collection->setPageSize($limit);
        
        return $collection;
    }

    /**
     * Get logins by IP address
     *
     * @param string $ipAddress
     * @param int $limit
     * @return \Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection
     */
    public function getLoginsByIp($ipAddress, $limit = 100)
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('ip_address', $ipAddress);
        $collection->setOrder('login_time', 'DESC');
        $collection->setPageSize($limit);
        
        return $collection;
    }

    /**
     * Get logins within a date range
     *
     * @param string $fromDate Format: Y-m-d H:i:s
     * @param string $toDate Format: Y-m-d H:i:s
     * @param int $limit
     * @return \Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection
     */
    public function getLoginsByDateRange($fromDate, $toDate, $limit = 100)
    {
        $collection = $this->collectionFactory->create();
        $collection->addDateRangeFilter($fromDate, $toDate);
        $collection->setOrder('login_time', 'DESC');
        $collection->setPageSize($limit);
        
        return $collection;
    }

    /**
     * Check if brute force attack is happening
     *
     * @param string $username
     * @param int $failedAttempts Threshold
     * @param int $minutes Time window
     * @return bool
     */
    public function isBruteForceAttack($username, $failedAttempts = 5, $minutes = 30)
    {
        $count = $this->getFailedAttemptsForUser($username, $minutes);
        return $count >= $failedAttempts;
    }

    /**
     * Get login statistics
     *
     * @return array
     */
    public function getStatistics()
    {
        $collection = $this->collectionFactory->create();
        
        $stats = [
            'total_logins' => $collection->getSize(),
            'successful_logins' => $this->collectionFactory->create()
                ->addStatusFilter('success')->getSize(),
            'failed_logins' => $this->collectionFactory->create()
                ->addStatusFilter('failed')->getSize(),
            'unique_users' => $this->getUniqueUsers(),
            'unique_ips' => $this->getUniqueIps(),
        ];
        
        return $stats;
    }

    /**
     * Get count of unique users
     *
     * @return int
     */
    protected function getUniqueUsers()
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToSelect('username');
        $collection->getSelect()->distinct(true);
        
        return $collection->getSize();
    }

    /**
     * Get count of unique IPs
     *
     * @return int
     */
    protected function getUniqueIps()
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToSelect('ip_address');
        $collection->getSelect()->distinct(true);
        
        return $collection->getSize();
    }

    /**
     * Save login history record
     *
     * @param LoginHistory $loginHistory
     * @return LoginHistory
     */
    public function save(LoginHistory $loginHistory)
    {
        return $loginHistory->save();
    }

    /**
     * Delete login history record
     *
     * @param LoginHistory $loginHistory
     * @return bool
     */
    public function delete(LoginHistory $loginHistory)
    {
        return $loginHistory->delete();
    }
}
