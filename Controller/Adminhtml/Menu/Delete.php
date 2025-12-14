<?php
declare(strict_types=1);

namespace MageOS\Menu\Controller\Adminhtml\Menu;

use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;
use MageOS\Menu\Controller\Adminhtml\Menu;

class Delete extends Menu
{

    /**
     * Delete action
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = $this->getRequest()->getParam('menu_id');
        if ($id) {
            try {
                $this->menuRepository->deleteById($id);
                $this->messageManager->addSuccessMessage(__('You deleted the Menu.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['menu_id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find a Menu to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}

