<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInner implements \JsonSerializable
{
    /**
     * @var int
     */
    protected ?int $materialId = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInnerTagsInner[]
     */
    protected ?array $tags = null;

    /**
     * @return int
     */
    public function getMaterialId(): ?int
    {
        return $this->materialId;
    }

    /**
     * @param int $materialId
     * @return self
     */
    public function setMaterialId(?int $materialId): self
    {
        $this->materialId = $materialId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInnerTagsInner[]
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInnerTagsInner[] $tags
     * @return self
     */
    public function setTags(?array $tags): self
    {
        $this->tags = $tags;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->materialId !== null) {
            $result['material_id'] = $this->materialId;
        }
        if ($this->tags !== null) {
            $result['tags'] = $this->tags;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['material_id'] ?? null) !== null) {
            $obj->materialId = (int) $v;
        }
        if (($v = $data['tags'] ?? null) !== null && is_array($v)) {
            $obj->tags = array_map(fn ($vv) => \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInnerTagsInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
