<?php
/**
 * Author: Ramesh Dhayal
 * Email: rameshdhayal786@gmail.com
 */
namespace Ramesh\AdminLoginHistory\Block\Adminhtml\LoginHistory;

use Magento\Backend\Block\Widget\Grid\Extended;
use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Helper\Data;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\Collection;
use Ramesh\AdminLoginHistory\Model\ResourceModel\LoginHistory\CollectionFactory;

class Grid extends Extended
{
    /**
     * @var CollectionFactory
     */
    protected $_collectionFactory;

    public function __construct(
        Context $context,
        Data $backendHelper,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Initialize grid
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('login_history_grid');
        $this->setDefaultSort('login_time');
        $this->setDefaultDir('desc');
        $this->setSaveParametersInSession(true);
        $this->setUseAjax(true);
    }

    /**
     * Get collection
     */
    protected function _getCollectionClass()
    {
        return Collection::class;
    }

    /**
     * Prepare collection
     */
    protected function _prepareCollection()
    {
        $collection = $this->_collectionFactory->create();
        $this->setCollection($collection);

        return parent::_prepareCollection();
    }

    /**
     * Prepare columns
     */
    protected function _prepareColumns()
    {
        // ID Column
        $this->addColumn('id', [
            'header' => __('ID'),
            'index' => 'id',
            'type' => 'number',
            'width' => '50px'
        ]);

        // Username Column
        $this->addColumn('username', [
            'header' => __('Username'),
            'index' => 'username',
            'type' => 'text',
        ]);

        // IP Address Column
        $this->addColumn('ip_address', [
            'header' => __('IP Address'),
            'index' => 'ip_address',
            'type' => 'text',
            'width' => '150px'
        ]);

        // User Agent Column
        $this->addColumn('user_agent', [
            'header' => __('User Agent'),
            'index' => 'user_agent',
            'type' => 'text',
            'truncate' => 50,
        ]);

        // Status Column
        $this->addColumn('status', [
            'header' => __('Status'),
            'index' => 'status',
            'type' => 'options',
            'options' => [
                'success' => __('Success'),
                'failed' => __('Failed')
            ],
            'filter_condition_callback' => [$this, '_filterStatusCondition'],
            'width' => '100px'
        ]);

        // Failure Reason Column (only shows for failed logins)
        $this->addColumn('failure_reason', [
            'header' => __('Failure Reason'),
            'index' => 'failure_reason',
            'type' => 'text',
            'truncate' => 50,
        ]);

        // Login Time Column
        $this->addColumn('login_time', [
            'header' => __('Login Date/Time'),
            'index' => 'login_time',
            'type' => 'datetime',
            'width' => '180px'
        ]);

        return parent::_prepareColumns();
    }

    /**
     * Filter status condition
     */
    public function _filterStatusCondition($collection, $column)
    {
        if (!$value = $column->getFilter()->getValue()) {
            return $this;
        }
        $this->getCollection()->addFieldToFilter('status', $value);
        return $this;
    }

    /**
     * Get grid URL
     */
    public function getGridUrl()
    {
        return $this->getUrl('ramesh_admin_login_history/loginhistory/grid', ['_current' => true]);
    }
}
