<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
	namespace Ramesh\AdminLoginHistory\Observer;
	
	use Magento\Framework\Event\ObserverInterface;
	use Magento\Framework\Event\Observer;
	use Ramesh\AdminLoginHistory\Model\LoginHistoryFactory;
	use Magento\Framework\Stdlib\DateTime\DateTime;
	use Psr\Log\LoggerInterface;
	
	class LogAdminLoginFailed implements ObserverInterface
	{
		/**
		 * @var LoginHistoryFactory
		 */
		protected $loginHistoryFactory;
		
		/**
		 * @var DateTime
		 */
		protected $dateTime;
		
		/**
		 * @var LoggerInterface
		 */
		protected $logger;
		
		public function __construct(
			LoginHistoryFactory $loginHistoryFactory,
			DateTime $dateTime,
			LoggerInterface $logger
		) {
			$this->loginHistoryFactory = $loginHistoryFactory;
			$this->dateTime = $dateTime;
			$this->logger = $logger;
		}
		
		/**
		 * Execute observer to log failed admin login
		 */
		public function execute(Observer $observer)
		{
			try {
				$username = $observer->getEvent()->getUserName();
				$exception = $observer->getEvent()->getException();
				
				$failureReason = 'Invalid credentials';
				if ($exception instanceof \Exception) {
					$failureReason = $exception->getMessage();
				}
				
				// Create new login history record
				$loginHistoryModel = $this->loginHistoryFactory->create();
				$loginHistoryModel
					->setUsername($username)
					->setIpAddress($this->getClientIp())
					->setUserAgent($this->getUserAgent())
					->setStatus('failed')
					->setFailureReason($failureReason)
					->setLoginTime($this->dateTime->gmtDate('Y-m-d H:i:s'))
					->save();
				
				$this->logger->warning('Admin login failed for user: ' . $username . ' | Reason: ' . $failureReason);
			} catch (\Exception $e) {
				$this->logger->error('Error logging admin login failure: ' . $e->getMessage());
			}
		}
		
		/**
		 * Get client IP address
		 */
		protected function getClientIp()
		{
			$ipKeys = [
				'HTTP_CF_CONNECTING_IP',  // CloudFlare
				'HTTP_X_FORWARDED_FOR',
				'HTTP_X_FORWARDED',
				'HTTP_FORWARDED_FOR',
				'HTTP_FORWARDED',
				'HTTP_CLIENT_IP',
				'REMOTE_ADDR',
			];
			
			foreach ($ipKeys as $key) {
				if (!empty($_SERVER[$key])) {
					$ips = explode(',', $_SERVER[$key]);
					$ip = trim($ips[0]);
					
					if (filter_var($ip, FILTER_VALIDATE_IP)) {
						return $ip;
					}
				}
			}
			
			return 'Unknown';
		}
		
		/**
		 * Get user agent string
		 */
		protected function getUserAgent()
		{
			return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
		}
	}
