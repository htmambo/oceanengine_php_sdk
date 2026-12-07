<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class AdvertiserAdvInfoListV2ResponseDataAccountInfosInnerPunishDetailInner implements \JsonSerializable
{
    /**
     * @var int
     */
    protected ?int $advertiserId = null;

    /**
     * @var string
     */
    protected ?string $punishTime = null;

    /**
     * @var int
     */
    protected ?int $punishType = null;

    /**
     * @var string
     */
    protected ?string $reason = null;

    /**
     * @var string
     */
    protected ?string $startTime = null;

    /**
     * @return int
     */
    public function getAdvertiserId(): ?int
    {
        return $this->advertiserId;
    }

    /**
     * @param int $advertiserId
     * @return self
     */
    public function setAdvertiserId(?int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * @return string
     */
    public function getPunishTime(): ?string
    {
        return $this->punishTime;
    }

    /**
     * @param string $punishTime
     * @return self
     */
    public function setPunishTime(?string $punishTime): self
    {
        $this->punishTime = $punishTime;
        return $this;
    }

    /**
     * @return int
     */
    public function getPunishType(): ?int
    {
        return $this->punishType;
    }

    /**
     * @param int $punishType
     * @return self
     */
    public function setPunishType(?int $punishType): self
    {
        $this->punishType = $punishType;
        return $this;
    }

    /**
     * @return string
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }

    /**
     * @param string $reason
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;
        return $this;
    }

    /**
     * @return string
     */
    public function getStartTime(): ?string
    {
        return $this->startTime;
    }

    /**
     * @param string $startTime
     * @return self
     */
    public function setStartTime(?string $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->advertiserId !== null) {
            $result['advertiser_id'] = $this->advertiserId;
        }
        if ($this->punishTime !== null) {
            $result['punish_time'] = $this->punishTime;
        }
        if ($this->punishType !== null) {
            $result['punish_type'] = $this->punishType;
        }
        if ($this->reason !== null) {
            $result['reason'] = $this->reason;
        }
        if ($this->startTime !== null) {
            $result['start_time'] = $this->startTime;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['advertiser_id'] ?? null) !== null) {
            $obj->advertiserId = (int) $v;
        }
        if (($v = $data['punish_time'] ?? null) !== null) {
            $obj->punishTime = (string) $v;
        }
        if (($v = $data['punish_type'] ?? null) !== null) {
            $obj->punishType = (int) $v;
        }
        if (($v = $data['reason'] ?? null) !== null) {
            $obj->reason = (string) $v;
        }
        if (($v = $data['start_time'] ?? null) !== null) {
            $obj->startTime = (string) $v;
        }
        return $obj;
    }
}
