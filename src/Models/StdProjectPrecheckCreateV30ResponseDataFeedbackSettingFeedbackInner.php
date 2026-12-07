<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInner implements \JsonSerializable
{
    /**
     * 建议应用的候选补丁；同一个候选内的字段需要整体修改。
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInner[]
     */
    protected ?array $candidates = null;

    /**
     * 轻舟 request 中主要可修改字段的 lower_snake_case 路径。
     * @var string
     */
    protected ?string $fieldPath = null;

    /**
     * feedback.setting_feedback.filled 返回字段
     * @var bool
     */
    protected ?bool $filled = null;

    /**
     * feedback.setting_feedback.message 返回字段
     * @var string
     */
    protected ?string $message = null;

    /**
     * 同一个内部字段由多个 MAPI 字段共同派生时的其余来源路径。
     * @var string[]
     */
    protected ?array $relatedFieldPaths = null;

    /**
     * feedback.setting_feedback.rules 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerRulesInner[]
     */
    protected ?array $rules = null;

    /**
     * 建议应用的候选补丁；同一个候选内的字段需要整体修改。
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInner[]
     */
    public function getCandidates(): ?array
    {
        return $this->candidates;
    }

    /**
     * 建议应用的候选补丁；同一个候选内的字段需要整体修改。
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInner[] $candidates
     * @return self
     */
    public function setCandidates(?array $candidates): self
    {
        $this->candidates = $candidates;
        return $this;
    }

    /**
     * 轻舟 request 中主要可修改字段的 lower_snake_case 路径。
     * @return string
     */
    public function getFieldPath(): ?string
    {
        return $this->fieldPath;
    }

    /**
     * 轻舟 request 中主要可修改字段的 lower_snake_case 路径。
     * @param string $fieldPath
     * @return self
     */
    public function setFieldPath(?string $fieldPath): self
    {
        $this->fieldPath = $fieldPath;
        return $this;
    }

    /**
     * feedback.setting_feedback.filled 返回字段
     * @return bool
     */
    public function getFilled(): ?bool
    {
        return $this->filled;
    }

    /**
     * feedback.setting_feedback.filled 返回字段
     * @param bool $filled
     * @return self
     */
    public function setFilled(?bool $filled): self
    {
        $this->filled = $filled;
        return $this;
    }

    /**
     * feedback.setting_feedback.message 返回字段
     * @return string
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * feedback.setting_feedback.message 返回字段
     * @param string $message
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;
        return $this;
    }

    /**
     * 同一个内部字段由多个 MAPI 字段共同派生时的其余来源路径。
     * @return string[]
     */
    public function getRelatedFieldPaths(): ?array
    {
        return $this->relatedFieldPaths;
    }

    /**
     * 同一个内部字段由多个 MAPI 字段共同派生时的其余来源路径。
     * @param string[] $relatedFieldPaths
     * @return self
     */
    public function setRelatedFieldPaths(?array $relatedFieldPaths): self
    {
        $this->relatedFieldPaths = $relatedFieldPaths;
        return $this;
    }

    /**
     * feedback.setting_feedback.rules 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerRulesInner[]
     */
    public function getRules(): ?array
    {
        return $this->rules;
    }

    /**
     * feedback.setting_feedback.rules 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerRulesInner[] $rules
     * @return self
     */
    public function setRules(?array $rules): self
    {
        $this->rules = $rules;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->candidates !== null) {
            $result['candidates'] = $this->candidates;
        }
        if ($this->fieldPath !== null) {
            $result['field_path'] = $this->fieldPath;
        }
        if ($this->filled !== null) {
            $result['filled'] = $this->filled;
        }
        if ($this->message !== null) {
            $result['message'] = $this->message;
        }
        if ($this->relatedFieldPaths !== null) {
            $result['related_field_paths'] = $this->relatedFieldPaths;
        }
        if ($this->rules !== null) {
            $result['rules'] = $this->rules;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['candidates'] ?? null) !== null && is_array($v)) {
            $obj->candidates = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerCandidatesInner::fromArray($vv), $v);
        }
        if (($v = $data['field_path'] ?? null) !== null) {
            $obj->fieldPath = (string) $v;
        }
        if (($v = $data['filled'] ?? null) !== null) {
            $obj->filled = (bool) $v;
        }
        if (($v = $data['message'] ?? null) !== null) {
            $obj->message = (string) $v;
        }
        if (($v = $data['related_field_paths'] ?? null) !== null && is_array($v)) {
            $obj->relatedFieldPaths = $v;
        }
        if (($v = $data['rules'] ?? null) !== null && is_array($v)) {
            $obj->rules = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerRulesInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
