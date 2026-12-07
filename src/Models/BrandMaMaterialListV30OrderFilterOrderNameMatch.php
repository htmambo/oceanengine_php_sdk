<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class BrandMaMaterialListV30OrderFilterOrderNameMatch implements \JsonSerializable
{
    /**
     * 预定单名称查询参数
     * @var string
     */
    protected ?string $query = null;

    /**
     * 匹配方式：match, match_phrase, wildcard
     * @var string
     */
    protected ?string $type = null;

    /**
     * 预定单名称查询参数
     * @return string
     */
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * 预定单名称查询参数
     * @param string $query
     * @return self
     */
    public function setQuery(?string $query): self
    {
        $this->query = $query;
        return $this;
    }

    /**
     * 匹配方式：match, match_phrase, wildcard
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * 匹配方式：match, match_phrase, wildcard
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
