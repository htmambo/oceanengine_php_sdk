<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class QianchuanScenarioCreateV10Request implements \JsonSerializable
{
    /**
     * 广告主 ID，仅用于千川场景鉴权
     * @var int
     */
    protected ?int $advertiserId = null;

    /**
     * 结合当前会话已确认事实后可独立理解的自然语言问题
     * @var string
     */
    protected ?string $query = null;

    /**
     * 调用方生成的本次请求唯一追踪 ID
     * @var string
     */
    protected ?string $requestId = null;

    /**
     * 广告主 ID，仅用于千川场景鉴权
     * @return int
     */
    public function getAdvertiserId(): ?int
    {
        return $this->advertiserId;
    }

    /**
     * 广告主 ID，仅用于千川场景鉴权
     * @param int $advertiserId
     * @return self
     */
    public function setAdvertiserId(?int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * 结合当前会话已确认事实后可独立理解的自然语言问题
     * @return string
     */
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * 结合当前会话已确认事实后可独立理解的自然语言问题
     * @param string $query
     * @return self
     */
    public function setQuery(?string $query): self
    {
        $this->query = $query;
        return $this;
    }

    /**
     * 调用方生成的本次请求唯一追踪 ID
     * @return string
     */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    /**
     * 调用方生成的本次请求唯一追踪 ID
     * @param string $requestId
     * @return self
     */
    public function setRequestId(?string $requestId): self
    {
        $this->requestId = $requestId;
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
        if ($this->query !== null) {
            $result['query'] = $this->query;
        }
        if ($this->requestId !== null) {
            $result['request_id'] = $this->requestId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['advertiser_id'] ?? null) !== null) {
            $obj->advertiserId = (int) $v;
        }
        if (($v = $data['query'] ?? null) !== null) {
            $obj->query = (string) $v;
        }
        if (($v = $data['request_id'] ?? null) !== null) {
            $obj->requestId = (string) $v;
        }
        return $obj;
    }
}
