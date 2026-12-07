<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsStdSettingTemplateGetV30TemplateDeliveryMedium implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium
     */
    protected ?string $deliveryMedium = null;

    /**
     * @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium
     */
    protected ?string $multiDeliveryMedium = null;

    /**
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium
     */
    public function getDeliveryMedium(): ?string
    {
        return $this->deliveryMedium;
    }

    /**
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium $deliveryMedium
     * @return self
     */
    public function setDeliveryMedium(?string $deliveryMedium): self
    {
        $this->deliveryMedium = $deliveryMedium;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium
     */
    public function getMultiDeliveryMedium(): ?string
    {
        return $this->multiDeliveryMedium;
    }

    /**
     * @param \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium $multiDeliveryMedium
     * @return self
     */
    public function setMultiDeliveryMedium(?string $multiDeliveryMedium): self
    {
        $this->multiDeliveryMedium = $multiDeliveryMedium;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->deliveryMedium !== null) {
            $result['delivery_medium'] = $this->deliveryMedium;
        }
        if ($this->multiDeliveryMedium !== null) {
            $result['multi_delivery_medium'] = $this->multiDeliveryMedium;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['delivery_medium'] ?? null) !== null) {
            $obj->deliveryMedium = (string) $v;
        }
        if (($v = $data['multi_delivery_medium'] ?? null) !== null) {
            $obj->multiDeliveryMedium = (string) $v;
        }
        return $obj;
    }
}
