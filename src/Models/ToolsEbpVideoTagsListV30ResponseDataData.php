<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsListV30ResponseDataData implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataErrorsInner[]
     */
    protected ?array $errors = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInner[]
     */
    protected ?array $materials = null;

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataErrorsInner[]
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataErrorsInner[] $errors
     * @return self
     */
    public function setErrors(?array $errors): self
    {
        $this->errors = $errors;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInner[]
     */
    public function getMaterials(): ?array
    {
        return $this->materials;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInner[] $materials
     * @return self
     */
    public function setMaterials(?array $materials): self
    {
        $this->materials = $materials;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->errors !== null) {
            $result['errors'] = $this->errors;
        }
        if ($this->materials !== null) {
            $result['materials'] = $this->materials;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['errors'] ?? null) !== null && is_array($v)) {
            $obj->errors = array_map(fn ($vv) => \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataErrorsInner::fromArray($vv), $v);
        }
        if (($v = $data['materials'] ?? null) !== null && is_array($v)) {
            $obj->materials = array_map(fn ($vv) => \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataDataMaterialsInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
