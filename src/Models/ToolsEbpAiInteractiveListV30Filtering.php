<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpAiInteractiveListV30Filtering implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\ToolsEbpAiInteractiveListV30FilteringAuditStatus
     */
    protected ?string $auditStatus = null;

    /**
     * 根据上传时间进行过滤的截止时间，与start_time搭配使用。格式：yyyy-mm-dd
     * @var string
     */
    protected ?string $endTime = null;

    /**
     * 素材mid列表
     * @var int[]
     */
    protected ?array $materialIds = null;

    /**
     * 素材类型 当前默认仅支持basic，后续会新增组合素材等玩法
     * @var string
     */
    protected ?string $materialType = null;

    /**
     * 根据上传时间进行过滤的起始时间，与end_time搭配使用。格式：yyyy-mm-dd
     * @var string
     */
    protected ?string $startTime = null;

    /**
     * @return \Oceanengine\Models\ToolsEbpAiInteractiveListV30FilteringAuditStatus
     */
    public function getAuditStatus(): ?string
    {
        return $this->auditStatus;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpAiInteractiveListV30FilteringAuditStatus $auditStatus
     * @return self
     */
    public function setAuditStatus(?string $auditStatus): self
    {
        $this->auditStatus = $auditStatus;
        return $this;
    }

    /**
     * 根据上传时间进行过滤的截止时间，与start_time搭配使用。格式：yyyy-mm-dd
     * @return string
     */
    public function getEndTime(): ?string
    {
        return $this->endTime;
    }

    /**
     * 根据上传时间进行过滤的截止时间，与start_time搭配使用。格式：yyyy-mm-dd
     * @param string $endTime
     * @return self
     */
    public function setEndTime(?string $endTime): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    /**
     * 素材mid列表
     * @return int[]
     */
    public function getMaterialIds(): ?array
    {
        return $this->materialIds;
    }

    /**
     * 素材mid列表
     * @param int[] $materialIds
     * @return self
     */
    public function setMaterialIds(?array $materialIds): self
    {
        $this->materialIds = $materialIds;
        return $this;
    }

    /**
     * 素材类型 当前默认仅支持basic，后续会新增组合素材等玩法
     * @return string
     */
    public function getMaterialType(): ?string
    {
        return $this->materialType;
    }

    /**
     * 素材类型 当前默认仅支持basic，后续会新增组合素材等玩法
     * @param string $materialType
     * @return self
     */
    public function setMaterialType(?string $materialType): self
    {
        $this->materialType = $materialType;
        return $this;
    }

    /**
     * 根据上传时间进行过滤的起始时间，与end_time搭配使用。格式：yyyy-mm-dd
     * @return string
     */
    public function getStartTime(): ?string
    {
        return $this->startTime;
    }

    /**
     * 根据上传时间进行过滤的起始时间，与end_time搭配使用。格式：yyyy-mm-dd
     * @param string $startTime
     * @return self
     */
    public function setStartTime(?string $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->auditStatus !== null) {
            $result['audit_status'] = $this->auditStatus;
        }
        if ($this->endTime !== null) {
            $result['end_time'] = $this->endTime;
        }
        if ($this->materialIds !== null) {
            $result['material_ids'] = $this->materialIds;
        }
        if ($this->materialType !== null) {
            $result['material_type'] = $this->materialType;
        }
        if ($this->startTime !== null) {
            $result['start_time'] = $this->startTime;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['audit_status'] ?? null) !== null) {
            $obj->auditStatus = (string) $v;
        }
        if (($v = $data['end_time'] ?? null) !== null) {
            $obj->endTime = (string) $v;
        }
        if (($v = $data['material_ids'] ?? null) !== null && is_array($v)) {
            $obj->materialIds = $v;
        }
        if (($v = $data['material_type'] ?? null) !== null) {
            $obj->materialType = (string) $v;
        }
        if (($v = $data['start_time'] ?? null) !== null) {
            $obj->startTime = (string) $v;
        }
        return $obj;
    }
}
