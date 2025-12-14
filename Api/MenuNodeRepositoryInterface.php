<?php
declare(strict_types=1);

namespace MageOS\Menu\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\Menu\Api\Data\MenuNodeInterface;

interface MenuNodeRepositoryInterface
{

    /**
     * Save menu_node
     * @param MenuNodeInterface $menuNode
     * @return MenuNodeInterface
     * @throws LocalizedException
     */
    public function save(
        MenuNodeInterface $menuNode
    ): MenuNodeInterface;

    /**
     * Retrieve menu_node
     * @param int $menuNodeId
     * @return MenuNodeInterface
     * @throws LocalizedException
     */
    public function get(int $menuNodeId): MenuNodeInterface;

    /**
     * Retrieve menu_node matching the specified criteria.
     * @param SearchCriteriaInterface $searchCriteria
     * @return SearchResultsInterface
     * @throws LocalizedException
     */
    public function getList(
        SearchCriteriaInterface $searchCriteria
    ): SearchResultsInterface;

    /**
     * Delete menu_node
     * @param MenuNodeInterface $menuNode
     * @return bool true on success
     * @throws LocalizedException
     */
    public function delete(
        MenuNodeInterface $menuNode
    ): bool;

    /**
     * Delete menu_node by ID
     * @param int $menuNodeId
     * @return bool true on success
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function deleteById(int $menuNodeId): bool;
}

