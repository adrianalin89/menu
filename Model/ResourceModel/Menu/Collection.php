<?php
declare(strict_types=1);

namespace MageOS\Menu\Model\ResourceModel\Menu;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use MageOS\Menu\Model\Menu;
use MageOS\Menu\Model\ResourceModel\Menu as MenuResource;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'menu_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            Menu::class,
            MenuResource::class
        );
    }
}

