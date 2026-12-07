<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedbackSettingFeedbackInnerRulesInner implements \JsonSerializable
{
    /**
     * CSV规则使用完整表头。 普通规则可以填写生效条件，不传表示始终生效。
     * @var string
     */
    protected ?string $condition = null;

    /**
     * CSV规则使用完整候选行。 普通规则填写字段需要满足的要求。
     * @var string
     */
    protected ?string $requirement = null;

    /**
     * CSV规则使用完整表头。 普通规则可以填写生效条件，不传表示始终生效。
     * @return string
     */
    public function getCondition(): ?string
    {
        return $this->condition;
    }

    /**
     * CSV规则使用完整表头。 普通规则可以填写生效条件，不传表示始终生效。
     * @param string $condition
     * @return self
     */
    public function setCondition(?string $condition): self
    {
        $this->condition = $condition;
        return $this;
    }

    /**
     * CSV规则使用完整候选行。 普通规则填写字段需要满足的要求。
     * @return string
     */
    public function getRequirement(): ?string
    {
        return $this->requirement;
    }

    /**
     * CSV规则使用完整候选行。 普通规则填写字段需要满足的要求。
     * @param string $requirement
     * @return self
     */
    public function setRequirement(?string $requirement): self
    {
        $this->requirement = $requirement;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->condition !== null) {
            $result['condition'] = $this->condition;
        }
        if ($this->requirement !== null) {
            $result['requirement'] = $this->requirement;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['condition'] ?? null) !== null) {
            $obj->condition = (string) $v;
        }
        if (($v = $data['requirement'] ?? null) !== null) {
            $obj->requirement = (string) $v;
        }
        return $obj;
    }
}
