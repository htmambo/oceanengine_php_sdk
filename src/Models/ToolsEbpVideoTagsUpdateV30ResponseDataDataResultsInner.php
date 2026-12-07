<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInner implements \JsonSerializable
{
    /**
     * @var int
     */
    protected ?int $errorCode = null;

    /**
     * @var string
     */
    protected ?string $errorMessage = null;

    /**
     * @var int
     */
    protected ?int $materialId = null;

    /**
     * @var bool
     */
    protected ?bool $success = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInnerTagsInner[]
     */
    protected ?array $tags = null;

    /**
     * @return int
     */
    public function getErrorCode(): ?int
    {
        return $this->errorCode;
    }

    /**
     * @param int $errorCode
     * @return self
     */
    public function setErrorCode(?int $errorCode): self
    {
        $this->errorCode = $errorCode;
        return $this;
    }

    /**
     * @return string
     */
    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    /**
     * @param string $errorMessage
     * @return self
     */
    public function setErrorMessage(?string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;
        return $this;
    }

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
     * @return bool
     */
    public function getSuccess(): ?bool
    {
        return $this->success;
    }

    /**
     * @param bool $success
     * @return self
     */
    public function setSuccess(?bool $success): self
    {
        $this->success = $success;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInnerTagsInner[]
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInnerTagsInner[] $tags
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
        if ($this->errorCode !== null) {
            $result['error_code'] = $this->errorCode;
        }
        if ($this->errorMessage !== null) {
            $result['error_message'] = $this->errorMessage;
        }
        if ($this->materialId !== null) {
            $result['material_id'] = $this->materialId;
        }
        if ($this->success !== null) {
            $result['success'] = $this->success;
        }
        if ($this->tags !== null) {
            $result['tags'] = $this->tags;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['error_code'] ?? null) !== null) {
            $obj->errorCode = (int) $v;
        }
        if (($v = $data['error_message'] ?? null) !== null) {
            $obj->errorMessage = (string) $v;
        }
        if (($v = $data['material_id'] ?? null) !== null) {
            $obj->materialId = (int) $v;
        }
        if (($v = $data['success'] ?? null) !== null) {
            $obj->success = (bool) $v;
        }
        if (($v = $data['tags'] ?? null) !== null && is_array($v)) {
            $obj->tags = array_map(fn ($vv) => \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30ResponseDataDataResultsInnerTagsInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
