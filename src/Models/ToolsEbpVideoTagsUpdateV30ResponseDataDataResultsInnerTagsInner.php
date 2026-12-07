<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInnerTagsInner implements \JsonSerializable
{
    /**
     * 标签 ID；系统标签为稳定配置 ID，自定义标签为标签定义 ID
     * @var int
     */
    protected ?int $tagId = null;

    /**
     * 标签名称
     * @var string
     */
    protected ?string $tagName = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType
     */
    protected ?string $tagType = null;

    /**
     * 标签 ID；系统标签为稳定配置 ID，自定义标签为标签定义 ID
     * @return int
     */
    public function getTagId(): ?int
    {
        return $this->tagId;
    }

    /**
     * 标签 ID；系统标签为稳定配置 ID，自定义标签为标签定义 ID
     * @param int $tagId
     * @return self
     */
    public function setTagId(?int $tagId): self
    {
        $this->tagId = $tagId;
        return $this;
    }

    /**
     * 标签名称
     * @return string
     */
    public function getTagName(): ?string
    {
        return $this->tagName;
    }

    /**
     * 标签名称
     * @param string $tagName
     * @return self
     */
    public function setTagName(?string $tagName): self
    {
        $this->tagName = $tagName;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType
     */
    public function getTagType(): ?string
    {
        return $this->tagType;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType $tagType
     * @return self
     */
    public function setTagType(?string $tagType): self
    {
        $this->tagType = $tagType;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->tagId !== null) {
            $result['tag_id'] = $this->tagId;
        }
        if ($this->tagName !== null) {
            $result['tag_name'] = $this->tagName;
        }
        if ($this->tagType !== null) {
            $result['tag_type'] = $this->tagType;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['tag_id'] ?? null) !== null) {
            $obj->tagId = (int) $v;
        }
        if (($v = $data['tag_name'] ?? null) !== null) {
            $obj->tagName = (string) $v;
        }
        if (($v = $data['tag_type'] ?? null) !== null) {
            $obj->tagType = (string) $v;
        }
        return $obj;
    }
}
