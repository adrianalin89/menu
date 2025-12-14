<?php
declare(strict_types=1);

namespace MageOS\Menu\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Menu extends AbstractDb
{

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            'menu_entity',
            'menu_id'
        );
    }
}

