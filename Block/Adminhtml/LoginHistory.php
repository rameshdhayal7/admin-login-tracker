<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Block\Adminhtml;

use Magento\Backend\Block\Widget\Grid\Container;

class LoginHistory extends Container
{
    /**
     * Initialize block
     */
    protected function _construct()
    {
        parent::_construct();
        $this->_objectId = 'id';
        $this->_blockGroup = 'Ramesh_AdminLoginHistory';
        $this->_controller = 'loginhistory';
        $this->pageConfig->getTitle()->set(__('Admin Login History'));
    }
}
