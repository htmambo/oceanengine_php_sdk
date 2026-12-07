<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30AvailableGoalsInner implements \JsonSerializable
{
    /**
     * 当前浅层转化目标下可用的深度目标组合。
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsInnerDeepGoalsInner[]
     */
    protected ?array $deepGoals = null;

    /**
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsExternalAction
     */
    protected ?string $externalAction = null;

    /**
     * 当前浅层转化目标下可用的深度目标组合。
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsInnerDeepGoalsInner[]
     */
    public function getDeepGoals(): ?array
    {
        return $this->deepGoals;
    }

    /**
     * 当前浅层转化目标下可用的深度目标组合。
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsInnerDeepGoalsInner[] $deepGoals
     * @return self
     */
    public function setDeepGoals(?array $deepGoals): self
    {
        $this->deepGoals = $deepGoals;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsExternalAction
     */
    public function getExternalAction(): ?string
    {
        return $this->externalAction;
    }

    /**
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsExternalAction $externalAction
     * @return self
     */
    public function setExternalAction(?string $externalAction): self
    {
        $this->externalAction = $externalAction;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->deepGoals !== null) {
            $result['deep_goals'] = $this->deepGoals;
        }
        if ($this->externalAction !== null) {
            $result['external_action'] = $this->externalAction;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['deep_goals'] ?? null) !== null && is_array($v)) {
            $obj->deepGoals = array_map(fn ($vv) => \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsInnerDeepGoalsInner::fromArray($vv), $v);
        }
        if (($v = $data['external_action'] ?? null) !== null) {
            $obj->externalAction = (string) $v;
        }
        return $obj;
    }
}
