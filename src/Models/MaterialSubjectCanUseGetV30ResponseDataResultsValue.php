<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialSubjectCanUseGetV30ResponseDataResultsValue implements \JsonSerializable
{
    /**
     * @var bool
     */
    protected ?bool $canUse = null;

    /**
     * @return bool
     */
    public function getCanUse(): ?bool
    {
        return $this->canUse;
    }

    /**
     * @param bool $canUse
     * @return self
     */
    public function setCanUse(?bool $canUse): self
    {
        $this->canUse = $canUse;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->canUse !== null) {
            $result['can_use'] = $this->canUse;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['can_use'] ?? null) !== null) {
            $obj->canUse = (bool) $v;
        }
        return $obj;
    }
}
