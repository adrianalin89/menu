<?php
declare(strict_types=1);

namespace MageOS\Menu\Model;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchResultsFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\Menu\Api\Data\MenuInterface;
use MageOS\Menu\Api\Data\MenuInterfaceFactory;
use MageOS\Menu\Api\MenuRepositoryInterface;
use MageOS\Menu\Model\ResourceModel\Menu as ResourceMenu;
use MageOS\Menu\Model\ResourceModel\Menu\CollectionFactory as MenuCollectionFactory;

class MenuRepository implements MenuRepositoryInterface
{
    public function __construct(
        protected readonly ResourceMenu $resource,
        protected readonly MenuInterfaceFactory $menuFactory,
        protected readonly SearchResultsFactory $searchResultsFactory,
        protected readonly MenuCollectionFactory $menuCollectionFactory,
        protected readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function save(MenuInterface $menu): MenuInterface
    {
        try {
            $this->resource->save($menu);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the menu: %1',
                $exception->getMessage()
            ));
        }
        return $menu;
    }

    /**
     * @inheritDoc
     */
    public function get(string|int $menuId): MenuInterface
    {
        $menu = $this->menuFactory->create();
        $this->resource->load($menu, $menuId);
        if (!$menu->getId()) {
            throw new NoSuchEntityException(__('Menu with id "%1" does not exist.', $menuId));
        }
        return $menu;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        SearchCriteriaInterface $searchSearchCriteria
    ): SearchResultsInterface
    {
        $collection = $this->menuCollectionFactory->create();

        $this->collectionProcessor->process($searchSearchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchSearchCriteria);

        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }

        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(MenuInterface $menu): bool
    {
        try {
            $menuModel = $this->menuFactory->create();
            $this->resource->load($menuModel, $menu->getMenuId());
            $this->resource->delete($menuModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the menu: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById(string|int $menuId): bool
    {
        return $this->delete($this->get($menuId));
    }

    /**
     * @inheritDoc
     */
    public function setIsActiveByIds(array $ids,int $isActive): void
    {
        $collection = $this->menuCollectionFactory->create();
        $connection = $collection->getConnection();
        $connection->update(
            'menu_entity',
            ['is_active' => $isActive],
            ['menu_id IN (?)' => $ids]
        );
    }
}

