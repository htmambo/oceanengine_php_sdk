<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30ConfirmedFieldsInner implements \JsonSerializable
{
    /**
     * Setting 字段路径，例如 budget、audience.gender。
     * @var string
     */
    protected ?string $fieldPath = null;

    /**
     * 完整 JSON 值的字符串表示，例如 \"100\"、\"true\"、\"\\\"ON\\\"\"；服务端在查询前校验 JSON 格式。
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
     * 完整 JSON 值的字符串表示，例如 \"100\"、\"true\"、\"\\\"ON\\\"\"；服务端在查询前校验 JSON 格式。
     * @return string
     */
    public function getValueJson(): ?string
    {
        return $this->valueJson;
    }

    /**
     * 完整 JSON 值的字符串表示，例如 \"100\"、\"true\"、\"\\\"ON\\\"\"；服务端在查询前校验 JSON 格式。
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
        if (($v = $data['value_json'] ?? null) !== null) {
            $obj->valueJson = (string) $v;
        }
        return $obj;
    }
}
