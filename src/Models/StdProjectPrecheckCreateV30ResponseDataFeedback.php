<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedback implements \JsonSerializable
{
    /**
     * feedback.results 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInner[]
     */
    protected ?array $results = null;

    /**
     * feedback.setting_feedback 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInner[]
     */
    protected ?array $settingFeedback = null;

    /**
     * feedback.results 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInner[]
     */
    public function getResults(): ?array
    {
        return $this->results;
    }

    /**
     * feedback.results 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInner[] $results
     * @return self
     */
    public function setResults(?array $results): self
    {
        $this->results = $results;
        return $this;
    }

    /**
     * feedback.setting_feedback 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInner[]
     */
    public function getSettingFeedback(): ?array
    {
        return $this->settingFeedback;
    }

    /**
     * feedback.setting_feedback 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInner[] $settingFeedback
     * @return self
     */
    public function setSettingFeedback(?array $settingFeedback): self
    {
        $this->settingFeedback = $settingFeedback;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->results !== null) {
            $result['results'] = $this->results;
        }
        if ($this->settingFeedback !== null) {
            $result['setting_feedback'] = $this->settingFeedback;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['results'] ?? null) !== null && is_array($v)) {
            $obj->results = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInner::fromArray($vv), $v);
        }
        if (($v = $data['setting_feedback'] ?? null) !== null && is_array($v)) {
            $obj->settingFeedback = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
