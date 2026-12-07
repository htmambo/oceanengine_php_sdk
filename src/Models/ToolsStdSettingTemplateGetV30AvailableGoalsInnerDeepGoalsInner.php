<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30AvailableGoalsInnerDeepGoalsInner implements \JsonSerializable
{
    /**
     * 可用深度出价方式；未传时不限制，空列表表示该深度目标不参与匹配。
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepBidTypes[]
     */
    protected ?array $deepBidTypes = null;

    /**
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepExternalAction
     */
    protected ?string $deepExternalAction = null;

    /**
     * 可用深度出价方式；未传时不限制，空列表表示该深度目标不参与匹配。
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepBidTypes[]
     */
    public function getDeepBidTypes(): ?array
    {
        return $this->deepBidTypes;
    }

    /**
     * 可用深度出价方式；未传时不限制，空列表表示该深度目标不参与匹配。
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepBidTypes[] $deepBidTypes
     * @return self
     */
    public function setDeepBidTypes(?array $deepBidTypes): self
    {
        $this->deepBidTypes = $deepBidTypes;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepExternalAction
     */
    public function getDeepExternalAction(): ?string
    {
        return $this->deepExternalAction;
    }

    /**
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsDeepGoalsDeepExternalAction $deepExternalAction
     * @return self
     */
    public function setDeepExternalAction(?string $deepExternalAction): self
    {
        $this->deepExternalAction = $deepExternalAction;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->deepBidTypes !== null) {
            $result['deep_bid_types'] = $this->deepBidTypes;
        }
        if ($this->deepExternalAction !== null) {
            $result['deep_external_action'] = $this->deepExternalAction;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['deep_bid_types'] ?? null) !== null && is_array($v)) {
            $obj->deepBidTypes = $v;
        }
        if (($v = $data['deep_external_action'] ?? null) !== null) {
            $obj->deepExternalAction = (string) $v;
        }
        return $obj;
    }
}
