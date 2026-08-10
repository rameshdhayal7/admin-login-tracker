<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Helper\Table;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\CollectionFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;

class ViewLoginHistory extends Command
{
    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var DateTime
     */
    protected $dateTime;

    public function __construct(
        CollectionFactory $collectionFactory,
        DateTime $dateTime
    ) {
        parent::__construct();
        $this->collectionFactory = $collectionFactory;
        $this->dateTime = $dateTime;
    }

    /**
     * Configure command
     */
    protected function configure()
    {
        $this->setName('admin:login-history:view')
            ->setDescription('View admin login history from CLI')
            ->addOption(
                'username',
                'u',
                InputOption::VALUE_OPTIONAL,
                'Filter by username'
            )
            ->addOption(
                'status',
                's',
                InputOption::VALUE_OPTIONAL,
                'Filter by status (success/failed)'
            )
            ->addOption(
                'limit',
                'l',
                InputOption::VALUE_OPTIONAL,
                'Limit number of records',
                20
            );
    }

    /**
     * Execute command
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $collection = $this->collectionFactory->create()
            ->setOrder('login_time', 'DESC')
            ->setPageSize($input->getOption('limit'));

        if ($input->getOption('username')) {
            $collection->addFieldToFilter('username', $input->getOption('username'));
        }

        if ($input->getOption('status')) {
            $collection->addFieldToFilter('status', $input->getOption('status'));
        }

        if ($collection->getSize() === 0) {
            $output->writeln('<info>No login history records found.</info>');
            return 0;
        }

        $table = new Table($output);
        $table->setHeaders([
            'ID',
            'Username',
            'IP Address',
            'Status',
            'User Agent',
            'Login Time'
        ]);

        foreach ($collection as $item) {
            $table->addRow([
                $item->getId(),
                $item->getUsername(),
                $item->getIpAddress(),
                strtoupper($item->getStatus()),
                substr($item->getUserAgent(), 0, 40),
                $item->getLoginTime()
            ]);
        }

        $table->render();

        $output->writeln('');
        $output->writeln('<info>Total records: ' . $collection->getSize() . '</info>');

        return 0;
    }
}
