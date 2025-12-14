<?php
declare(strict_types=1);

namespace MageOS\Menu\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\Menu\Api\Data\MenuInterface;

interface MenuRepositoryInterface
{

    /**
     * Save menu
     * @param MenuInterface $menu
     * @return MenuInterface
     * @throws LocalizedException
     */
    public function save(
        MenuInterface $menu
    ): MenuInterface;

    /**
     * Retrieve menu
     * @param int $menuId
     * @return MenuInterface
     * @throws LocalizedException
     */
    public function get(int $menuId): MenuInterface;

    /**
     * Retrieve menu matching the specified criteria.
     * @param SearchCriteriaInterface $searchSearchCriteria
     * @return SearchResultsInterface
     * @throws LocalizedException
     */
    public function getList(
        SearchCriteriaInterface $searchSearchCriteria
    ): SearchResultsInterface;

    /**
     * Delete menu
     * @param MenuInterface $menu
     * @return bool true on success
     * @throws LocalizedException
     */
    public function delete(
        MenuInterface $menu
    ): bool;

    /**
     * Delete menu by ID
     * @param int $menuId
     * @return bool true on success
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function deleteById(int $menuId): bool;

    /**
     * Updates is_active for given menu ids
     * @param array $ids
     * @param int $isActive
     * @return void
     */
    public function setIsActiveByIds(array $ids, int $isActive): void;
}

