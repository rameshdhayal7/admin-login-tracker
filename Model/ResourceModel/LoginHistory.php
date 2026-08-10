<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class LoginHistory extends AbstractDb
{
    /**
     * Initialize resource model
     */
    protected function _construct()
    {
        $this->_init('ramesh_admin_login_history', 'id');
    }
}
