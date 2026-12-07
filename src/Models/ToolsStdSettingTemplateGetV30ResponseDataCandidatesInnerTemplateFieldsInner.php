<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30ResponseDataCandidatesInnerTemplateFieldsInner implements \JsonSerializable
{
    /**
     * Setting 字段路径，例如 budget、audience.gender。
     * @var string
     */
    protected ?string $fieldPath = null;

    /**
     * 字段类型：1 为实际值，2 为已填写标记，3 为未填写标记。
     * @var int
     */
    protected ?int $kind = null;

    /**
     * kind 为 1 时返回完整 JSON 值的字符串表示，调用方按 JSON 解析后获取实际值。
     * @var string
     */
    protected ?string $valueJson = null;

    /**
     * Setting 字段路径，例如 budget、audience.gender。
     * @return string
     */
    public function getFieldPath(): ?string
    {
        return $this->fieldPath;
    }

    /**
     * Setting 字段路径，例如 budget、audience.gender。
     * @param string $fieldPath
     * @return self
     */
    public function setFieldPath(?string $fieldPath): self
    {
        $this->fieldPath = $fieldPath;
        return $this;
    }

    /**
     * 字段类型：1 为实际值，2 为已填写标记，3 为未填写标记。
     * @return int
     */
    public function getKind(): ?int
    {
        return $this->kind;
    }

    /**
     * 字段类型：1 为实际值，2 为已填写标记，3 为未填写标记。
     * @param int $kind
     * @return self
     */
    public function setKind(?int $kind): self
    {
        $this->kind = $kind;
        return $this;
    }

    /**
     * kind 为 1 时返回完整 JSON 值的字符串表示，调用方按 JSON 解析后获取实际值。
     * @return string
     */
    public function getValueJson(): ?string
    {
        return $this->valueJson;
    }

    /**
     * kind 为 1 时返回完整 JSON 值的字符串表示，调用方按 JSON 解析后获取实际值。
     * @param string $valueJson
     * @return self
     */
    public function setValueJson(?string $valueJson): self
    {
        $this->valueJson = $valueJson;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->fieldPath !== null) {
            $result['field_path'] = $this->fieldPath;
        }
        if ($this->kind !== null) {
            $result['kind'] = $this->kind;
        }
        if ($this->valueJson !== null) {
            $result['value_json'] = $this->valueJson;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['field_path'] ?? null) !== null) {
            $obj->fieldPath = (string) $v;
        }
        if (($v = $data['kind'] ?? null) !== null) {
            $obj->kind = (int) $v;
        }
        if (($v = $data['value_json'] ?? null) !== null) {
            $obj->valueJson = (string) $v;
        }
        return $obj;
    }
}
