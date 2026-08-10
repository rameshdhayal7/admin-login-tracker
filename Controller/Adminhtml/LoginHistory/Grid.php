<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Controller\Adminhtml\LoginHistory;
	
	use Magento\Backend\App\Action;
	use Magento\Backend\App\Action\Context;
	use Magento\Framework\Controller\Result\RawFactory;
	
	class Grid extends Action
	{
		/**
		 * @var RawFactory
		 */
		protected $resultRawFactory;
		
		const ADMIN_RESOURCE = 'Ramesh_AdminLoginHistory::login_history_view';
		
		public function __construct(
			Context $context,
			RawFactory $resultRawFactory
		) {
			parent::__construct($context);
			$this->resultRawFactory = $resultRawFactory;
		}
		
		/**
		 * Execute action
		 */
		public function execute()
		{
			$resultRaw = $this->resultRawFactory->create();
			$resultRaw->setContents(
				$this->_view->getLayout()
					->createBlock('Ramesh\AdminLoginHistory\Block\Adminhtml\LoginHistory\Grid')
					->toHtml()
			);
			
			return $resultRaw;
		}
	}
