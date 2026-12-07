<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30RequestInternalAdvertiserInfo implements \JsonSerializable
{
    /**
     * internal_advertiser_info.advertising_volume 参数
     * @var int
     */
    protected ?int $advertisingVolume = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30InternalAdvertiserInfoClassify
     */
    protected ?string $classify = null;

    /**
     * internal_advertiser_info.inner_project_id 参数
     * @var string
     */
    protected ?string $innerProjectId = null;

    /**
     * internal_advertiser_info.item_number 参数
     * @var string
     */
    protected ?string $itemNumber = null;

    /**
     * internal_advertiser_info.advertising_volume 参数
     * @return int
     */
    public function getAdvertisingVolume(): ?int
    {
        return $this->advertisingVolume;
    }

    /**
     * internal_advertiser_info.advertising_volume 参数
     * @param int $advertisingVolume
     * @return self
     */
    public function setAdvertisingVolume(?int $advertisingVolume): self
    {
        $this->advertisingVolume = $advertisingVolume;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30InternalAdvertiserInfoClassify
     */
    public function getClassify(): ?string
    {
        return $this->classify;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30InternalAdvertiserInfoClassify $classify
     * @return self
     */
    public function setClassify(?string $classify): self
    {
        $this->classify = $classify;
        return $this;
    }

    /**
     * internal_advertiser_info.inner_project_id 参数
     * @return string
     */
    public function getInnerProjectId(): ?string
    {
        return $this->innerProjectId;
    }

    /**
     * internal_advertiser_info.inner_project_id 参数
     * @param string $innerProjectId
     * @return self
     */
    public function setInnerProjectId(?string $innerProjectId): self
    {
        $this->innerProjectId = $innerProjectId;
        return $this;
    }

    /**
     * internal_advertiser_info.item_number 参数
     * @return string
     */
    public function getItemNumber(): ?string
    {
        return $this->itemNumber;
    }

    /**
     * internal_advertiser_info.item_number 参数
     * @param string $itemNumber
     * @return self
     */
    public function setItemNumber(?string $itemNumber): self
    {
        $this->itemNumber = $itemNumber;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->advertisingVolume !== null) {
            $result['advertising_volume'] = $this->advertisingVolume;
        }
        if ($this->classify !== null) {
            $result['classify'] = $this->classify;
        }
        if ($this->innerProjectId !== null) {
            $result['inner_project_id'] = $this->innerProjectId;
        }
        if ($this->itemNumber !== null) {
            $result['item_number'] = $this->itemNumber;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['advertising_volume'] ?? null) !== null) {
            $obj->advertisingVolume = (int) $v;
        }
        if (($v = $data['classify'] ?? null) !== null) {
            $obj->classify = (string) $v;
        }
        if (($v = $data['inner_project_id'] ?? null) !== null) {
            $obj->innerProjectId = (string) $v;
        }
        if (($v = $data['item_number'] ?? null) !== null) {
            $obj->itemNumber = (string) $v;
        }
        return $obj;
    }
}
