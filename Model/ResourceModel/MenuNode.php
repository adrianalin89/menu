<?php
declare(strict_types=1);

namespace MageOS\Menu\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class MenuNode extends AbstractDb
{

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            'menu_node_entity',
            'node_id'
        );
    }
}

