<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Ramesh\AdminLoginHistory\Model\LoginHistory;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory as LoginHistoryResource;

class Collection extends AbstractCollection
{
    /**
     * Initialize collection model
     */
    protected function _construct()
    {
        $this->_init(LoginHistory::class, LoginHistoryResource::class);
    }

    /**
     * Add filter by username
     */
    public function addUsernameFilter($username)
    {
        return $this->addFieldToFilter('username', ['eq' => $username]);
    }

    /**
     * Add filter by status
     */
    public function addStatusFilter($status)
    {
        return $this->addFieldToFilter('status', ['eq' => $status]);
    }

    /**
     * Add filter by date range
     */
    public function addDateRangeFilter($fromDate, $toDate)
    {
        return $this->addFieldToFilter('login_time', ['from' => $fromDate, 'to' => $toDate]);
    }

    /**
     * Get failed login attempts for a specific user
     */
    public function getFailedAttemptsForUser($username, $minutes = 30)
    {
        $datetime = new \DateTime();
        $datetime->modify("-{$minutes} minutes");
        
        return $this
            ->addFieldToFilter('username', ['eq' => $username])
            ->addFieldToFilter('status', ['eq' => 'failed'])
            ->addFieldToFilter('login_time', ['gteq' => $datetime->format('Y-m-d H:i:s')])
            ->getSize();
    }
}
