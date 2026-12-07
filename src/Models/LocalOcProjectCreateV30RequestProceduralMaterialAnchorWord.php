<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord implements \JsonSerializable
{
    /**
     * 自定义锚点文案
     * @var string
     */
    protected ?string $customAnchorWord = null;

    /**
     * 自定义锚点文案
     * @return string
     */
    public function getCustomAnchorWord(): ?string
    {
        return $this->customAnchorWord;
    }

    /**
     * 自定义锚点文案
     * @param string $customAnchorWord
     * @return self
     */
    public function setCustomAnchorWord(?string $customAnchorWord): self
    {
        $this->customAnchorWord = $customAnchorWord;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->customAnchorWord !== null) {
            $result['custom_anchor_word'] = $this->customAnchorWord;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['custom_anchor_word'] ?? null) !== null) {
            $obj->customAnchorWord = (string) $v;
        }
        return $obj;
    }
}
