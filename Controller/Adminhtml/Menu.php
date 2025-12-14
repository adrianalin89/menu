<?php
declare(strict_types=1);

namespace MageOS\Menu\Controller\Adminhtml;

use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\Registry;
use MageOS\Menu\Model\MenuRepository;
use Magento\Backend\Model\View\Result\ForwardFactory;
use Magento\Framework\View\Result\PageFactory;
abstract class Menu extends \Magento\Backend\App\Action
{
    const string ADMIN_RESOURCE = 'MageOS_Menu::top_level';

    public function __construct(
        Context $context,
        protected readonly Registry $coreRegistry,
        protected readonly MenuRepository $menuRepository,
        protected readonly ForwardFactory $resultForwardFactory,
        protected readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    /**
     * Init page
     *
     * @param Page $resultPage
     * @return Page
     */
    public function initPage(Page $resultPage): Page
    {
        $resultPage->setActiveMenu(self::ADMIN_RESOURCE)
            ->addBreadcrumb(__('MageOS'), __('MageOS'))
            ->addBreadcrumb(__('Menu'), __('Menu'));
        return $resultPage;
    }
}

