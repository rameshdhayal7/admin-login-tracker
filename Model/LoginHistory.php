<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Model;

use Magento\Framework\Model\AbstractModel;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory as LoginHistoryResource;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection;

class LoginHistory extends AbstractModel
{
    protected $_idFieldName = 'id';

    protected function _construct()
    {
        $this->_init(LoginHistoryResource::class, Collection::class);
    }

    /**
     * Get login history ID
     */
    public function getId()
    {
        return $this->getData('id');
    }

    /**
     * Set login history ID
     */
    public function setId($id)
    {
        return $this->setData('id', $id);
    }

    /**
     * Get username
     */
    public function getUsername()
    {
        return $this->getData('username');
    }

    /**
     * Set username
     */
    public function setUsername($username)
    {
        return $this->setData('username', $username);
    }

    /**
     * Get IP address
     */
    public function getIpAddress()
    {
        return $this->getData('ip_address');
    }

    /**
     * Set IP address
     */
    public function setIpAddress($ipAddress)
    {
        return $this->setData('ip_address', $ipAddress);
    }

    /**
     * Get user agent
     */
    public function getUserAgent()
    {
        return $this->getData('user_agent');
    }

    /**
     * Set user agent
     */
    public function setUserAgent($userAgent)
    {
        return $this->setData('user_agent', $userAgent);
    }

    /**
     * Get login status
     */
    public function getStatus()
    {
        return $this->getData('status');
    }

    /**
     * Set login status
     */
    public function setStatus($status)
    {
        return $this->setData('status', $status);
    }

    /**
     * Get failure reason
     */
    public function getFailureReason()
    {
        return $this->getData('failure_reason');
    }

    /**
     * Set failure reason
     */
    public function setFailureReason($reason)
    {
        return $this->setData('failure_reason', $reason);
    }

    /**
     * Get login timestamp
     */
    public function getLoginTime()
    {
        return $this->getData('login_time');
    }

    /**
     * Set login timestamp
     */
    public function setLoginTime($loginTime)
    {
        return $this->setData('login_time', $loginTime);
    }
}
