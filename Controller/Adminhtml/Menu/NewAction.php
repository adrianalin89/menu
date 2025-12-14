<?php
declare(strict_types=1);

namespace MageOS\Menu\Controller\Adminhtml\Menu;

use Magento\Framework\Controller\ResultInterface;
use MageOS\Menu\Controller\Adminhtml\Menu;

class NewAction extends Menu
{

    /**
     * New action
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $resultForward = $this->resultForwardFactory->create();
        return $resultForward->forward('edit');
    }
}

