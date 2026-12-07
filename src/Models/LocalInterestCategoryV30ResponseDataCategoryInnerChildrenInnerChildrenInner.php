<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalInterestCategoryV30ResponseDataCategoryInnerChildrenInnerChildrenInner implements \JsonSerializable
{
    /**
     * 兴趣子类目
     * @var \Oceanengine\Models\LocalInterestCategoryV30ResponseDataCategoryInnerChildrenInnerChildrenInnerChildrenInner[]
     */
    protected ?array $children = null;

    /**
     * 兴趣类目ID
     * @var int
     */
    protected ?int $id = null;

    /**
     * 兴趣类目名称
     * @var string
     */
    protected ?string $value = null;

    /**
     * 兴趣子类目
     * @return \Oceanengine\Models\LocalInterestCategoryV30ResponseDataCategoryInnerChildrenInnerChildrenInnerChildrenInner[]
     */
    public function getChildren(): ?array
    {
        return $this->children;
    }

    /**
     * 兴趣子类目
     * @param \Oceanengine\Models\LocalInterestCategoryV30ResponseDataCategoryInnerChildrenInnerChildrenInnerChildrenInner[] $children
     * @return self
     */
    public function setChildren(?array $children): self
    {
        $this->children = $children;
        return $this;
    }

    /**
     * 兴趣类目ID
     * @return int
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * 兴趣类目ID
     * @param int $id
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * 兴趣类目名称
     * @return string
     */
    public function getValue(): ?string
    {
        return $this->value;
    }

    /**
     * 兴趣类目名称
     * @param string $value
     * @return self
     */
    public function setValue(?string $value): self
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->children !== null) {
            $result['children'] = $this->children;
        }
        if ($this->id !== null) {
            $result['id'] = $this->id;
        }
        if ($this->value !== null) {
            $result['value'] = $this->value;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['children'] ?? null) !== null && is_array($v)) {
            $obj->children = array_map(fn ($vv) => \Oceanengine\Models\LocalInterestCategoryV30ResponseDataCategoryInnerChildrenInnerChildrenInnerChildrenInner::fromArray($vv), $v);
        }
        if (($v = $data['id'] ?? null) !== null) {
            $obj->id = (int) $v;
        }
        if (($v = $data['value'] ?? null) !== null) {
            $obj->value = (string) $v;
        }
        return $obj;
    }
}
