<?php
declare(strict_types=1);

namespace MageOS\Menu\Api\Data;

interface MenuNodeInterface
{
    const string NODE_ID = 'node_id';
    const string MENU_ID = 'menu_id';
    const string IS_ACTIVE = 'is_active';
    const string PARENT_ID = 'parent_id';
    const string POSITION = 'position';
    const string LEVEL = 'level';

    const string TYPE = 'type';
    const string ENTITY_TYPE_ID = 'entity_type_id';
    const string TITLE = 'title';

    /**
     * Get node_id
     * @return int|null
     */
    public function getNodeId(): ?int;

    /**
     * Set node_id
     * @param int $nodeId
     * @return MenuNodeInterface
     */
    public function setNodeId(int $nodeId): MenuNodeInterface;

    /**
     * Get menu_id
     * @return int|null
     */
    public function getMenuId(): ?int;

    /**
     * Set menu_id
     * @param int $menuId
     * @return MenuNodeInterface
     */
    public function setMenuId(int $menuId): MenuNodeInterface;

    /**
     * Get is_active
     * @return int|null
     */
    public function getIsActive(): ?int;

    /**
     * Set is_active
     * @param int $isActive
     * @return MenuNodeInterface
     */
    public function setIsActive(int $isActive): MenuNodeInterface;

    /**
     * Get parent_id
     * @return int|null
     */
    public function getParentId(): ?int;

    /**
     * Set parent_id
     * @param int $parentId
     * @return MenuNodeInterface
     */
    public function setParentId(int $parentId): MenuNodeInterface;

    /**
     * Get position
     * @return int|null
     */
    public function getPosition(): ?int;

    /**
     * Set position
     * @param int $position
     * @return MenuNodeInterface
     */
    public function setPosition(int $position): MenuNodeInterface;

    /**
     * Get level
     * @return int|null
     */
    public function getLevel(): ?int;

    /**
     * Set level
     * @param int $level
     * @return MenuNodeInterface
     */
    public function setLevel(int $level): MenuNodeInterface;

    /**
     * Get type
     * @return string|null
     */
    public function getType(): ?string;

    /**
     * Set type
     * @param string $type
     * @return MenuNodeInterface
     */
    public function setType(string $type): MenuNodeInterface;

    /**
     * Get entity_type_id
     * @return int|null
     */
    public function getEntityTypeId(): ?int;

    /**
     * Set entity_type_id
     * @param int $entityTypeId
     * @return MenuNodeInterface
     */
    public function setEntityTypeId(int $entityTypeId): MenuNodeInterface;

    /**
     * Get title
     * @return string|null
     */
    public function getTitle(): ?string;

    /**
     * Set title
     * @param string $title
     * @return MenuNodeInterface
     */
    public function setTitle(string $title): MenuNodeInterface;
}

