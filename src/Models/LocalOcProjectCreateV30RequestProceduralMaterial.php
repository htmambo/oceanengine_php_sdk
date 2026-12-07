<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalOcProjectCreateV30RequestProceduralMaterial implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord
     */
    protected ?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord $anchorWord = null;

    /**
     * 图文素材列表。
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialCarouselMaterialListInner[]
     */
    protected ?array $carouselMaterialList = null;

    /**
     * 标题素材列表。
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialTitleMaterialListInner[]
     */
    protected ?array $titleMaterialList = null;

    /**
     * 视频素材列表。
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialVideoMaterialListInner[]
     */
    protected ?array $videoMaterialList = null;

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord
     */
    public function getAnchorWord(): ?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord
    {
        return $this->anchorWord;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord $anchorWord
     * @return self
     */
    public function setAnchorWord(?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord $anchorWord): self
    {
        $this->anchorWord = $anchorWord;
        return $this;
    }

    /**
     * 图文素材列表。
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialCarouselMaterialListInner[]
     */
    public function getCarouselMaterialList(): ?array
    {
        return $this->carouselMaterialList;
    }

    /**
     * 图文素材列表。
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialCarouselMaterialListInner[] $carouselMaterialList
     * @return self
     */
    public function setCarouselMaterialList(?array $carouselMaterialList): self
    {
        $this->carouselMaterialList = $carouselMaterialList;
        return $this;
    }

    /**
     * 标题素材列表。
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialTitleMaterialListInner[]
     */
    public function getTitleMaterialList(): ?array
    {
        return $this->titleMaterialList;
    }

    /**
     * 标题素材列表。
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialTitleMaterialListInner[] $titleMaterialList
     * @return self
     */
    public function setTitleMaterialList(?array $titleMaterialList): self
    {
        $this->titleMaterialList = $titleMaterialList;
        return $this;
    }

    /**
     * 视频素材列表。
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialVideoMaterialListInner[]
     */
    public function getVideoMaterialList(): ?array
    {
        return $this->videoMaterialList;
    }

    /**
     * 视频素材列表。
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialVideoMaterialListInner[] $videoMaterialList
     * @return self
     */
    public function setVideoMaterialList(?array $videoMaterialList): self
    {
        $this->videoMaterialList = $videoMaterialList;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->anchorWord !== null) {
            $result['anchor_word'] = $this->anchorWord;
        }
        if ($this->carouselMaterialList !== null) {
            $result['carousel_material_list'] = $this->carouselMaterialList;
        }
        if ($this->titleMaterialList !== null) {
            $result['title_material_list'] = $this->titleMaterialList;
        }
        if ($this->videoMaterialList !== null) {
            $result['video_material_list'] = $this->videoMaterialList;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['anchor_word'] ?? null) !== null && is_array($v)) {
            $obj->anchorWord = \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialAnchorWord::fromArray($v);
        }
        if (($v = $data['carousel_material_list'] ?? null) !== null && is_array($v)) {
            $obj->carouselMaterialList = array_map(fn ($vv) => \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialCarouselMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['title_material_list'] ?? null) !== null && is_array($v)) {
            $obj->titleMaterialList = array_map(fn ($vv) => \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialTitleMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['video_material_list'] ?? null) !== null && is_array($v)) {
            $obj->videoMaterialList = array_map(fn ($vv) => \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterialVideoMaterialListInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
