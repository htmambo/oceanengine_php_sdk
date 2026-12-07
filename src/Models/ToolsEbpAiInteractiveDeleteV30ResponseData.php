<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpAiInteractiveDeleteV30ResponseData implements \JsonSerializable
{
    /**
     * 操作失败的AI互动素材mid列表，不在此列表中表示删除成功
     * @var int[]
     */
    protected ?array $failMaterialIds = null;

    /**
     * 操作失败的AI互动素材mid列表，不在此列表中表示删除成功
     * @return int[]
     */
    public function getFailMaterialIds(): ?array
    {
        return $this->failMaterialIds;
    }

    /**
     * 操作失败的AI互动素材mid列表，不在此列表中表示删除成功
     * @param int[] $failMaterialIds
     * @return self
     */
    public function setFailMaterialIds(?array $failMaterialIds): self
    {
        $this->failMaterialIds = $failMaterialIds;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->failMaterialIds !== null) {
            $result['fail_material_ids'] = $this->failMaterialIds;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['fail_material_ids'] ?? null) !== null && is_array($v)) {
            $obj->failMaterialIds = $v;
        }
        return $obj;
    }
}
