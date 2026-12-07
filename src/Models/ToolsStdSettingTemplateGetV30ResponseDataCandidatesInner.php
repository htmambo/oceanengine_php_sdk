<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30ResponseDataCandidatesInner implements \JsonSerializable
{
    /**
     * 模板推荐分。
     * @var int
     */
    protected ?int $recommendationScore = null;

    /**
     * 模板字段列表。
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInnerTemplateFieldsInner[]
     */
    protected ?array $templateFields = null;

    /**
     * 模板 ID。
     * @var string
     */
    protected ?string $templateId = null;

    /**
     * 模板推荐分。
     * @return int
     */
    public function getRecommendationScore(): ?int
    {
        return $this->recommendationScore;
    }

    /**
     * 模板推荐分。
     * @param int $recommendationScore
     * @return self
     */
    public function setRecommendationScore(?int $recommendationScore): self
    {
        $this->recommendationScore = $recommendationScore;
        return $this;
    }

    /**
     * 模板字段列表。
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInnerTemplateFieldsInner[]
     */
    public function getTemplateFields(): ?array
    {
        return $this->templateFields;
    }

    /**
     * 模板字段列表。
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInnerTemplateFieldsInner[] $templateFields
     * @return self
     */
    public function setTemplateFields(?array $templateFields): self
    {
        $this->templateFields = $templateFields;
        return $this;
    }

    /**
     * 模板 ID。
     * @return string
     */
    public function getTemplateId(): ?string
    {
        return $this->templateId;
    }

    /**
     * 模板 ID。
     * @param string $templateId
     * @return self
     */
    public function setTemplateId(?string $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->recommendationScore !== null) {
            $result['recommendation_score'] = $this->recommendationScore;
        }
        if ($this->templateFields !== null) {
            $result['template_fields'] = $this->templateFields;
        }
        if ($this->templateId !== null) {
            $result['template_id'] = $this->templateId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['recommendation_score'] ?? null) !== null) {
            $obj->recommendationScore = (int) $v;
        }
        if (($v = $data['template_fields'] ?? null) !== null && is_array($v)) {
            $obj->templateFields = array_map(fn ($vv) => \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInnerTemplateFieldsInner::fromArray($vv), $v);
        }
        if (($v = $data['template_id'] ?? null) !== null) {
            $obj->templateId = (string) $v;
        }
        return $obj;
    }
}
