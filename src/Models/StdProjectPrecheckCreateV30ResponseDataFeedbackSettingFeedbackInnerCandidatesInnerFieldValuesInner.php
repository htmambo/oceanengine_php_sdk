<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInnerFieldValuesInner implements \JsonSerializable
{
    /**
     * 轻舟 request 中字段的 lower_snake_case 路径。
     * @var string
     */
    protected ?string $fieldPath = null;

    /**
     * 按目标 MAPI 字段类型编码的 JSON 文本。
     * @var string
     */
    protected ?string $value = null;

    /**
     * 轻舟 request 中字段的 lower_snake_case 路径。
     * @return string
     */
    public function getFieldPath(): ?string
    {
        return $this->fieldPath;
    }

    /**
     * 轻舟 request 中字段的 lower_snake_case 路径。
     * @param string $fieldPath
     * @return self
     */
    public function setFieldPath(?string $fieldPath): self
    {
        $this->fieldPath = $fieldPath;
        return $this;
    }

    /**
     * 按目标 MAPI 字段类型编码的 JSON 文本。
     * @return string
     */
    public function getValue(): ?string
    {
        return $this->value;
    }

    /**
     * 按目标 MAPI 字段类型编码的 JSON 文本。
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
        if ($this->fieldPath !== null) {
            $result['field_path'] = $this->fieldPath;
        }
        if ($this->value !== null) {
            $result['value'] = $this->value;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['field_path'] ?? null) !== null) {
            $obj->fieldPath = (string) $v;
        }
        if (($v = $data['value'] ?? null) !== null) {
            $obj->value = (string) $v;
        }
        return $obj;
    }
}
