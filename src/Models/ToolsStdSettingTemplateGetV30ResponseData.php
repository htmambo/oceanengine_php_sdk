<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30ResponseData implements \JsonSerializable
{
    /**
     * 模板候选，按推荐分降序、模板 ID 升序排列。
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInner[]
     */
    protected ?array $candidates = null;

    /**
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30DataDataset
     */
    protected ?string $dataset = null;

    /**
     * 下一页游标，未返回或为空表示已读取完成。
     * @var string
     */
    protected ?string $nextCursor = null;

    /**
     * 本次查询使用的模板版本。
     * @var string
     */
    protected ?string $templateVersion = null;

    /**
     * 模板候选，按推荐分降序、模板 ID 升序排列。
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInner[]
     */
    public function getCandidates(): ?array
    {
        return $this->candidates;
    }

    /**
     * 模板候选，按推荐分降序、模板 ID 升序排列。
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInner[] $candidates
     * @return self
     */
    public function setCandidates(?array $candidates): self
    {
        $this->candidates = $candidates;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30DataDataset
     */
    public function getDataset(): ?string
    {
        return $this->dataset;
    }

    /**
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30DataDataset $dataset
     * @return self
     */
    public function setDataset(?string $dataset): self
    {
        $this->dataset = $dataset;
        return $this;
    }

    /**
     * 下一页游标，未返回或为空表示已读取完成。
     * @return string
     */
    public function getNextCursor(): ?string
    {
        return $this->nextCursor;
    }

    /**
     * 下一页游标，未返回或为空表示已读取完成。
     * @param string $nextCursor
     * @return self
     */
    public function setNextCursor(?string $nextCursor): self
    {
        $this->nextCursor = $nextCursor;
        return $this;
    }

    /**
     * 本次查询使用的模板版本。
     * @return string
     */
    public function getTemplateVersion(): ?string
    {
        return $this->templateVersion;
    }

    /**
     * 本次查询使用的模板版本。
     * @param string $templateVersion
     * @return self
     */
    public function setTemplateVersion(?string $templateVersion): self
    {
        $this->templateVersion = $templateVersion;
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
        if ($this->dataset !== null) {
            $result['dataset'] = $this->dataset;
        }
        if ($this->nextCursor !== null) {
            $result['next_cursor'] = $this->nextCursor;
        }
        if ($this->templateVersion !== null) {
            $result['template_version'] = $this->templateVersion;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['candidates'] ?? null) !== null && is_array($v)) {
            $obj->candidates = array_map(fn ($vv) => \Oceanengine\Models\ToolsStdSettingTemplateGetV30ResponseDataCandidatesInner::fromArray($vv), $v);
        }
        if (($v = $data['dataset'] ?? null) !== null) {
            $obj->dataset = (string) $v;
        }
        if (($v = $data['next_cursor'] ?? null) !== null) {
            $obj->nextCursor = (string) $v;
        }
        if (($v = $data['template_version'] ?? null) !== null) {
            $obj->templateVersion = (string) $v;
        }
        return $obj;
    }
}
