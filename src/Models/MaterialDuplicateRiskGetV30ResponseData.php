<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialDuplicateRiskGetV30ResponseData implements \JsonSerializable
{
    /**
     * 各素材的重复投放状态。
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ResponseDataResultsInner[]
     */
    protected ?array $results = null;

    /**
     * 各素材的重复投放状态。
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ResponseDataResultsInner[]
     */
    public function getResults(): ?array
    {
        return $this->results;
    }

    /**
     * 各素材的重复投放状态。
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ResponseDataResultsInner[] $results
     * @return self
     */
    public function setResults(?array $results): self
    {
        $this->results = $results;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->results !== null) {
            $result['results'] = $this->results;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['results'] ?? null) !== null && is_array($v)) {
            $obj->results = array_map(fn ($vv) => \Oceanengine\Models\MaterialDuplicateRiskGetV30ResponseDataResultsInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
