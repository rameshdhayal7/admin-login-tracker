<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Controller\Adminhtml\LoginHistory;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Backend\Model\Auth\Session;

class Index extends Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Session
     */
    protected $authSession;

    const ADMIN_RESOURCE = 'Ramesh_AdminLoginHistory::login_history_view';

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Session $authSession
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->authSession = $authSession;
    }

    /**
     * Execute action
     */
    public function execute()
    {
        // Check if user is authenticated
        if (!$this->authSession->isLoggedIn()) {
            $this->_redirect('adminhtml/auth/login');
            return;
        }

        // Create result page
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('Admin Login History'));
        $resultPage->setActiveMenu('Ramesh_AdminLoginHistory::login_history');
        $resultPage->addBreadcrumb(__('System'), __('System'));
        $resultPage->addBreadcrumb(__('Admin Activity'), __('Admin Activity'));
        $resultPage->addBreadcrumb(__('Login History'), __('Login History'));

        return $resultPage;
    }
}
