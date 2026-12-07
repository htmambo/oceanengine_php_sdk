<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30RequestKeywordsInner implements \JsonSerializable
{
    /**
     * keywords.bid 参数
     * @var float
     */
    protected ?float $bid = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsBidType
     */
    protected ?string $bidType = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsMatchType
     */
    protected ?string $matchType = null;

    /**
     * keywords.word 参数
     * @var string
     */
    protected ?string $word = null;

    /**
     * keywords.bid 参数
     * @return float
     */
    public function getBid(): ?float
    {
        return $this->bid;
    }

    /**
     * keywords.bid 参数
     * @param float $bid
     * @return self
     */
    public function setBid(?float $bid): self
    {
        $this->bid = $bid;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsBidType
     */
    public function getBidType(): ?string
    {
        return $this->bidType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsBidType $bidType
     * @return self
     */
    public function setBidType(?string $bidType): self
    {
        $this->bidType = $bidType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsMatchType
     */
    public function getMatchType(): ?string
    {
        return $this->matchType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30KeywordsMatchType $matchType
     * @return self
     */
    public function setMatchType(?string $matchType): self
    {
        $this->matchType = $matchType;
        return $this;
    }

    /**
     * keywords.word 参数
     * @return string
     */
    public function getWord(): ?string
    {
        return $this->word;
    }

    /**
     * keywords.word 参数
     * @param string $word
     * @return self
     */
    public function setWord(?string $word): self
    {
        $this->word = $word;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->bid !== null) {
            $result['bid'] = $this->bid;
        }
        if ($this->bidType !== null) {
            $result['bid_type'] = $this->bidType;
        }
        if ($this->matchType !== null) {
            $result['match_type'] = $this->matchType;
        }
        if ($this->word !== null) {
            $result['word'] = $this->word;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['bid'] ?? null) !== null) {
            $obj->bid = (float) $v;
        }
        if (($v = $data['bid_type'] ?? null) !== null) {
            $obj->bidType = (string) $v;
        }
        if (($v = $data['match_type'] ?? null) !== null) {
            $obj->matchType = (string) $v;
        }
        if (($v = $data['word'] ?? null) !== null) {
            $obj->word = (string) $v;
        }
        return $obj;
    }
}
