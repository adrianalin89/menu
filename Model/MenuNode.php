<?php
declare(strict_types=1);

namespace MageOS\Menu\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;
use MageOS\Menu\Api\Data\MenuNodeInterface;
use MageOS\Menu\Model\ResourceModel\MenuNode as MenuNodeResource;
class MenuNode extends AbstractModel implements MenuNodeInterface, IdentityInterface
{
    const string CACHE_TAG = 'mageos_menu_node';

    /**
     * @inheritDoc
     */
    public function _construct(): void
    {
        $this->_init(MenuNodeResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getNodeId(): ?int
    {
        return (int)$this->getData(self::NODE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setNodeId(string|int $nodeId): MenuNode
    {
        return $this->setData(self::NODE_ID, $nodeId);
    }

    /**
     * @inheritDoc
     */
    public function getMenuId(): ?int
    {
        return (int)$this->getData(self::MENU_ID);
    }

    /**
     * @inheritDoc
     */
    public function setMenuId(string|int $menuId): MenuNodeInterface
    {
        return $this->setData(self::MENU_ID, $menuId);
    }

    /**
     * @inheritDoc
     */
    public function getIsActive(): ?int
    {
        return (int)$this->getData(self::IS_ACTIVE);
    }

    /**
     * @inheritDoc
     */
    public function setIsActive(string|int $isActive): MenuNodeInterface
    {
        return $this->setData(self::IS_ACTIVE, $isActive);
    }

    /**
     * @inheritDoc
     */
    public function getParentId(): ?int
    {
        return (int)$this->getData(self::PARENT_ID);
    }

    /**
     * @inheritDoc
     */
    public function setParentId(int $parentId): MenuNodeInterface
    {
        return $this->setData(self::PARENT_ID, $parentId);
    }

    /**
     * @inheritDoc
     */
    public function getPosition(): ?int
    {
        return (int)$this->getData(self::POSITION);
    }

    /**
     * @inheritDoc
     */
    public function setPosition(int $position): MenuNodeInterface
    {
        return $this->setData(self::POSITION, $position);
    }

    /**
     * @inheritDoc
     */
    public function getLevel(): ?int
    {
        return (int)$this->getData(self::LEVEL);
    }

    /**
     * @inheritDoc
     */
    public function setLevel(int $level): MenuNodeInterface
    {
        return $this->setData(self::LEVEL, $level);
    }

    /**
     * @inheritDoc
     */
    public function getType(): ?string
    {
        return $this->getData(self::TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setType(string $type): MenuNodeInterface
    {
        return $this->setData(self::TYPE, $type);
    }

    /**
     * @inheritDoc
     */
    public function getEntityTypeId(): ?int
    {
        return (int)$this->getData(self::ENTITY_TYPE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityTypeId(string|int $entityTypeId): MenuNodeInterface
    {
        return $this->setData(self::ENTITY_TYPE_ID, $entityTypeId);
    }

    /**
     * @inheritDoc
     */
    public function getTitle(): ?string
    {
        return $this->getData(self::TITLE);
    }

    /**
     * @inheritDoc
     */
    public function setTitle(string $title): MenuNodeInterface
    {
        return $this->setData(self::TITLE, $title);
    }

    /**
     * @inheritdoc
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getNodeId()];
    }
}

