<?php
declare(strict_types=1);

namespace MageOS\Menu\Model;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchResultsFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\Menu\Api\Data\MenuNodeInterface;
use MageOS\Menu\Api\Data\MenuNodeInterfaceFactory;
use MageOS\Menu\Api\MenuNodeRepositoryInterface;
use MageOS\Menu\Model\ResourceModel\MenuNode as ResourceMenuNode;
use MageOS\Menu\Model\ResourceModel\MenuNode\CollectionFactory as MenuNodeCollectionFactory;

class MenuNodeRepository implements MenuNodeRepositoryInterface
{
    public function __construct(
        protected readonly ResourceMenuNode $resource,
        protected readonly MenuNodeInterfaceFactory $menuNodeFactory,
        protected readonly MenuNodeCollectionFactory $menuNodeCollectionFactory,
        protected readonly SearchResultsFactory $searchResultsFactory,
        protected readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function save(MenuNodeInterface $menuNode): MenuNodeInterface
    {
        try {
            $this->resource->save($menuNode);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the menuNode: %1',
                $exception->getMessage()
            ));
        }
        return $menuNode;
    }

    /**
     * @inheritDoc
     */
    public function get(string|int $menuNodeId): MenuNodeInterface
    {
        $menuNode = $this->menuNodeFactory->create();
        $this->resource->load($menuNode, $menuNodeId);
        if (!$menuNode->getId()) {
            throw new NoSuchEntityException(__('menu_node with id "%1" does not exist.', $menuNodeId));
        }
        return $menuNode;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        SearchCriteriaInterface $searchSearchCriteria
    ): SearchResultsInterface
    {
        $collection = $this->menuNodeCollectionFactory->create();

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
    public function delete(MenuNodeInterface $menuNode): bool
    {
        try {
            $menuNodeModel = $this->menuNodeFactory->create();
            $this->resource->load($menuNodeModel, $menuNode->getMenuNodeId());
            $this->resource->delete($menuNodeModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the menu_node: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById(string|int $menuNodeId): bool
    {
        return $this->delete($this->get($menuNodeId));
    }
}

