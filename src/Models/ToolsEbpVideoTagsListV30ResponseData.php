<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsListV30ResponseData implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData
     */
    protected ?\Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData $data = null;

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData
     */
    public function getData(): ?\Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData
    {
        return $this->data;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData $data
     * @return self
     */
    public function setData(?\Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData $data): self
    {
        $this->data = $data;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->data !== null) {
            $result['data'] = $this->data;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['data'] ?? null) !== null && is_array($v)) {
            $obj->data = \Oceanengine\Models\ToolsEbpVideoTagsListV30ResponseDataData::fromArray($v);
        }
        return $obj;
    }
}
