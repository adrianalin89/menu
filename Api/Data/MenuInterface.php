<?php
declare(strict_types=1);

namespace MageOS\Menu\Api\Data;

interface MenuInterface
{
    const string MENU_ID = 'menu_id';
    const string TITLE = 'title';
    const string IDENTIFIER = 'identifier';
    const string IS_ACTIVE = 'is_active';
    const string UPDATED_AT = 'updated_at';
    const string CREATED_AT = 'created_at';

    /**
     * Get menu_id
     * @return int|null
     */
    public function getMenuId(): ?int;

    /**
     * Set menu_id
     * @param int $menuId
     * @return MenuInterface
     */
    public function setMenuId(int $menuId): MenuInterface;

    /**
     * Get title
     * @return string|null
     */
    public function getTitle(): ?string;

    /**
     * Set title
     * @param string $title
     * @return MenuInterface
     */
    public function setTitle(string $title): MenuInterface;

    /**
     * Get identifier
     * @return string|null
     */
    public function getIdentifier(): ?string;

    /**
     * Set identifier
     * @param string $identifier
     * @return MenuInterface
     */
    public function setIdentifier(string $identifier): MenuInterface;

    /**
     * Get is_active
     * @return int|null
     */
    public function getIsActive(): ?int;

    /**
     * Set is_active
     * @param int $isActive
     * @return MenuInterface
     */
    public function setIsActive(int $isActive): MenuInterface;

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * Set created_at
     * @param string $createdAt
     * @return MenuInterface
     */
    public function setCreatedAt(string $createdAt): MenuInterface;

    /**
     * Get updated_at
     * @return string|null
     */
    public function getUpdatedAt(): ?string;

    /**
     * Set updated_at
     * @param string $updatedAt
     * @return MenuInterface
     */
    public function setUpdatedAt(string $updatedAt): MenuInterface;
}

