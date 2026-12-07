<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpAiInteractiveListV30ResponseData implements \JsonSerializable
{
    /**
     * 素材列表
     * @var \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataMaterialsInner[]
     */
    protected ?array $materials = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo
     */
    protected ?\Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo $pageInfo = null;

    /**
     * 素材列表
     * @return \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataMaterialsInner[]
     */
    public function getMaterials(): ?array
    {
        return $this->materials;
    }

    /**
     * 素材列表
     * @param \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataMaterialsInner[] $materials
     * @return self
     */
    public function setMaterials(?array $materials): self
    {
        $this->materials = $materials;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo
     */
    public function getPageInfo(): ?\Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo
    {
        return $this->pageInfo;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo $pageInfo
     * @return self
     */
    public function setPageInfo(?\Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo $pageInfo): self
    {
        $this->pageInfo = $pageInfo;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->materials !== null) {
            $result['materials'] = $this->materials;
        }
        if ($this->pageInfo !== null) {
            $result['page_info'] = $this->pageInfo;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['materials'] ?? null) !== null && is_array($v)) {
            $obj->materials = array_map(fn ($vv) => \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataMaterialsInner::fromArray($vv), $v);
        }
        if (($v = $data['page_info'] ?? null) !== null && is_array($v)) {
            $obj->pageInfo = \Oceanengine\Models\ToolsEbpAiInteractiveListV30ResponseDataPageInfo::fromArray($v);
        }
        return $obj;
    }
}
