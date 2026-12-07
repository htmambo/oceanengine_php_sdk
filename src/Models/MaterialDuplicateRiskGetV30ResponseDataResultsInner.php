<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialDuplicateRiskGetV30ResponseDataResultsInner implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30DataResultsDuplicateStatus
     */
    protected ?string $duplicateStatus = null;

    /**
     * 素材 ID。
     * @var int
     */
    protected ?int $materialId = null;

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30DataResultsDuplicateStatus
     */
    public function getDuplicateStatus(): ?string
    {
        return $this->duplicateStatus;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30DataResultsDuplicateStatus $duplicateStatus
     * @return self
     */
    public function setDuplicateStatus(?string $duplicateStatus): self
    {
        $this->duplicateStatus = $duplicateStatus;
        return $this;
    }

    /**
     * 素材 ID。
     * @return int
     */
    public function getMaterialId(): ?int
    {
        return $this->materialId;
    }

    /**
     * 素材 ID。
     * @param int $materialId
     * @return self
     */
    public function setMaterialId(?int $materialId): self
    {
        $this->materialId = $materialId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->duplicateStatus !== null) {
            $result['duplicate_status'] = $this->duplicateStatus;
        }
        if ($this->materialId !== null) {
            $result['material_id'] = $this->materialId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['duplicate_status'] ?? null) !== null) {
            $obj->duplicateStatus = (string) $v;
        }
        if (($v = $data['material_id'] ?? null) !== null) {
            $obj->materialId = (int) $v;
        }
        return $obj;
    }
}
