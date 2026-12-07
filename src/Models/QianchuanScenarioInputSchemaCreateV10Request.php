<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class QianchuanScenarioInputSchemaCreateV10Request implements \JsonSerializable
{
    /**
     * 千川投放账户 ID，仅用于轻舟业务鉴权
     * @var int
     */
    protected ?int $advertiserId = null;

    /**
     * 候选返回的 Profile Hash
     * @var string
     */
    protected ?string $expectedProfileHash = null;

    /**
     * 候选返回的发布记录 ID
     * @var int
     */
    protected ?int $expectedPublishedRecordId = null;

    /**
     * 候选返回的场景编码
     * @var string
     */
    protected ?string $scenarioCode = null;

    /**
     * 千川投放账户 ID，仅用于轻舟业务鉴权
     * @return int
     */
    public function getAdvertiserId(): ?int
    {
        return $this->advertiserId;
    }

    /**
     * 千川投放账户 ID，仅用于轻舟业务鉴权
     * @param int $advertiserId
     * @return self
     */
    public function setAdvertiserId(?int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * 候选返回的 Profile Hash
     * @return string
     */
    public function getExpectedProfileHash(): ?string
    {
        return $this->expectedProfileHash;
    }

    /**
     * 候选返回的 Profile Hash
     * @param string $expectedProfileHash
     * @return self
     */
    public function setExpectedProfileHash(?string $expectedProfileHash): self
    {
        $this->expectedProfileHash = $expectedProfileHash;
        return $this;
    }

    /**
     * 候选返回的发布记录 ID
     * @return int
     */
    public function getExpectedPublishedRecordId(): ?int
    {
        return $this->expectedPublishedRecordId;
    }

    /**
     * 候选返回的发布记录 ID
     * @param int $expectedPublishedRecordId
     * @return self
     */
    public function setExpectedPublishedRecordId(?int $expectedPublishedRecordId): self
    {
        $this->expectedPublishedRecordId = $expectedPublishedRecordId;
        return $this;
    }

    /**
     * 候选返回的场景编码
     * @return string
     */
    public function getScenarioCode(): ?string
    {
        return $this->scenarioCode;
    }

    /**
     * 候选返回的场景编码
     * @param string $scenarioCode
     * @return self
     */
    public function setScenarioCode(?string $scenarioCode): self
    {
        $this->scenarioCode = $scenarioCode;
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
        if ($this->expectedProfileHash !== null) {
            $result['expected_profile_hash'] = $this->expectedProfileHash;
        }
        if ($this->expectedPublishedRecordId !== null) {
            $result['expected_published_record_id'] = $this->expectedPublishedRecordId;
        }
        if ($this->scenarioCode !== null) {
            $result['scenario_code'] = $this->scenarioCode;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['advertiser_id'] ?? null) !== null) {
            $obj->advertiserId = (int) $v;
        }
        if (($v = $data['expected_profile_hash'] ?? null) !== null) {
            $obj->expectedProfileHash = (string) $v;
        }
        if (($v = $data['expected_published_record_id'] ?? null) !== null) {
            $obj->expectedPublishedRecordId = (int) $v;
        }
        if (($v = $data['scenario_code'] ?? null) !== null) {
            $obj->scenarioCode = (string) $v;
        }
        return $obj;
    }
}
