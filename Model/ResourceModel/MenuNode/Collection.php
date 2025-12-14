<?php
declare(strict_types=1);

namespace MageOS\Menu\Model\ResourceModel\MenuNode;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use MageOS\Menu\Model\MenuNode;
use MageOS\Menu\Model\ResourceModel\MenuNode as MenuNodeResource;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'node_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            MenuNode::class,
            MenuNodeResource::class
        );
    }
}

