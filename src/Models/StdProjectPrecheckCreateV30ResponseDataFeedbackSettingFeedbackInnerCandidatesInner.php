<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInner implements \JsonSerializable
{
    /**
     * feedback.setting_feedback.candidates.field_values 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInnerFieldValuesInner[]
     */
    protected ?array $fieldValues = null;

    /**
     * feedback.setting_feedback.candidates.field_values 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInnerFieldValuesInner[]
     */
    public function getFieldValues(): ?array
    {
        return $this->fieldValues;
    }

    /**
     * feedback.setting_feedback.candidates.field_values 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInnerFieldValuesInner[] $fieldValues
     * @return self
     */
    public function setFieldValues(?array $fieldValues): self
    {
        $this->fieldValues = $fieldValues;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->fieldValues !== null) {
            $result['field_values'] = $this->fieldValues;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['field_values'] ?? null) !== null && is_array($v)) {
            $obj->fieldValues = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInnerFieldValuesInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
