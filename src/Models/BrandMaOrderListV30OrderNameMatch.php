<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class BrandMaOrderListV30OrderNameMatch implements \JsonSerializable
{
    /**
     * 查询值
     * @var string
     */
    protected ?string $query = null;

    /**
     * 查询类型：match, match_phrase, wildcard
     * @var string
     */
    protected ?string $type = null;

    /**
     * 查询值
     * @return string
     */
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * 查询值
     * @param string $query
     * @return self
     */
    public function setQuery(?string $query): self
    {
        $this->query = $query;
        return $this;
    }

    /**
     * 查询类型：match, match_phrase, wildcard
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * 查询类型：match, match_phrase, wildcard
     * @param string $type
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->query !== null) {
            $result['query'] = $this->query;
        }
        if ($this->type !== null) {
            $result['type'] = $this->type;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['query'] ?? null) !== null) {
            $obj->query = (string) $v;
        }
        if (($v = $data['type'] ?? null) !== null) {
            $obj->type = (string) $v;
        }
        return $obj;
    }
}
