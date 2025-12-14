<?php
declare(strict_types=1);

namespace MageOS\Menu\Model;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\DataObject\IdentityInterface;
use MageOS\Menu\Api\Data\MenuInterface;
use MageOS\Menu\Model\ResourceModel\Menu as MenuResource;

class Menu extends AbstractModel implements MenuInterface, IdentityInterface
{
    const string CACHE_TAG = 'mageos_menu';

    /**
     * @inheritDoc
     */
    public function _construct(): void
    {
        $this->_init(MenuResource::class);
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
    public function setMenuId(string|int $menuId): MenuInterface
    {
        return $this->setData(self::MENU_ID, $menuId);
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
    public function setTitle(string $title): MenuInterface
    {
        return $this->setData(self::TITLE, $title);
    }

    /**
     * @inheritDoc
     */
    public function getIdentifier(): ?string
    {
        return $this->getData(self::IDENTIFIER);
    }

    /**
     * @inheritDoc
     */
    public function setIdentifier(string $identifier): MenuInterface
    {
        return $this->setData(self::IDENTIFIER, $identifier);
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
    public function setIsActive(string|int $isActive): MenuInterface
    {
        return $this->setData(self::IS_ACTIVE, $isActive);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt(string $createdAt): MenuInterface
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt(string $updatedAt): MenuInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }

    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getMenuId()];
    }

    public function getStores(): array
    {
        $connection = $this->getResource()->getConnection();
        $select = $connection->select()->from($this->getResource()->getTable('menu_store'), ['store_id'])->where(
            'menu_id = ?',
            $this->getMenuId()
        );
        return $connection->fetchCol($select);
    }

    /**
     * @param array $stores
     * @return bool
     */
    public function saveStores(array $stores): bool
    {
        if ($stores == $this->getStores()) {
            return false;
        }

        $connection = $this->getResource()->getConnection();
        $connection->beginTransaction();
        $table = $this->getResource()->getTable('menu_store');
        $connection->delete($table, ['menu_id = ?' => $this->getMenuId()]);
        foreach ($stores as $store) {
            $connection->insert($table, ['menu_id' => $this->getMenuId(), 'store_id' => $store]);
        }
        $connection->commit();

        return true;
    }
}

