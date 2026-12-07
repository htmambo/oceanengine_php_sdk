<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30RequestProjectMaterials implements \JsonSerializable
{
    /**
     * project_materials.anchor_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsAnchorMaterialListInner[]
     */
    protected ?array $anchorMaterialList = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType
     */
    protected ?string $anchorRelatedType = null;

    /**
     * project_materials.call_to_action_buttons 列表
     * @var string[]
     */
    protected ?array $callToActionButtons = null;

    /**
     * project_materials.carousel_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsCarouselMaterialListInner[]
     */
    protected ?array $carouselMaterialList = null;

    /**
     * project_materials.component_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsComponentMaterialListInner[]
     */
    protected ?array $componentMaterialList = null;

    /**
     * project_materials.dpa_image_mode 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode[]
     */
    protected ?array $dpaImageMode = null;

    /**
     * project_materials.external_url_field 参数
     * @var string
     */
    protected ?string $externalUrlField = null;

    /**
     * project_materials.external_url_material_list 列表
     * @var string[]
     */
    protected ?array $externalUrlMaterialList = null;

    /**
     * project_materials.external_url_params 参数
     * @var string
     */
    protected ?string $externalUrlParams = null;

    /**
     * project_materials.image_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsImageMaterialListInner[]
     */
    protected ?array $imageMaterialList = null;

    /**
     * project_materials.instant_play_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsInstantPlayMaterialListInner[]
     */
    protected ?array $instantPlayMaterialList = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo
     */
    protected ?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo $miniProgramInfo = null;

    /**
     * project_materials.open_url 参数
     * @var string
     */
    protected ?string $openUrl = null;

    /**
     * project_materials.open_url_field 参数
     * @var string
     */
    protected ?string $openUrlField = null;

    /**
     * project_materials.open_url_params 参数
     * @var string
     */
    protected ?string $openUrlParams = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType
     */
    protected ?string $openUrlType = null;

    /**
     * project_materials.open_urls 列表
     * @var string[]
     */
    protected ?array $openUrls = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOriginalVideoTitle
     */
    protected ?string $originalVideoTitle = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsParamsType
     */
    protected ?string $paramsType = null;

    /**
     * project_materials.playlet_series_url_list 列表
     * @var string[]
     */
    protected ?array $playletSeriesUrlList = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo
     */
    protected ?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo $productInfo = null;

    /**
     * project_materials.source 参数
     * @var string
     */
    protected ?string $source = null;

    /**
     * project_materials.title_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTitleMaterialListInner[]
     */
    protected ?array $titleMaterialList = null;

    /**
     * project_materials.trial_play_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTrialPlayMaterialListInner[]
     */
    protected ?array $trialPlayMaterialList = null;

    /**
     * project_materials.ulink_url 参数
     * @var string
     */
    protected ?string $ulinkUrl = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsUlinkUrlType
     */
    protected ?string $ulinkUrlType = null;

    /**
     * project_materials.video_material_list 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsVideoMaterialListInner[]
     */
    protected ?array $videoMaterialList = null;

    /**
     * project_materials.web_url_material_list 列表
     * @var string[]
     */
    protected ?array $webUrlMaterialList = null;

    /**
     * project_materials.anchor_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsAnchorMaterialListInner[]
     */
    public function getAnchorMaterialList(): ?array
    {
        return $this->anchorMaterialList;
    }

    /**
     * project_materials.anchor_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsAnchorMaterialListInner[] $anchorMaterialList
     * @return self
     */
    public function setAnchorMaterialList(?array $anchorMaterialList): self
    {
        $this->anchorMaterialList = $anchorMaterialList;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType
     */
    public function getAnchorRelatedType(): ?string
    {
        return $this->anchorRelatedType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType $anchorRelatedType
     * @return self
     */
    public function setAnchorRelatedType(?string $anchorRelatedType): self
    {
        $this->anchorRelatedType = $anchorRelatedType;
        return $this;
    }

    /**
     * project_materials.call_to_action_buttons 列表
     * @return string[]
     */
    public function getCallToActionButtons(): ?array
    {
        return $this->callToActionButtons;
    }

    /**
     * project_materials.call_to_action_buttons 列表
     * @param string[] $callToActionButtons
     * @return self
     */
    public function setCallToActionButtons(?array $callToActionButtons): self
    {
        $this->callToActionButtons = $callToActionButtons;
        return $this;
    }

    /**
     * project_materials.carousel_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsCarouselMaterialListInner[]
     */
    public function getCarouselMaterialList(): ?array
    {
        return $this->carouselMaterialList;
    }

    /**
     * project_materials.carousel_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsCarouselMaterialListInner[] $carouselMaterialList
     * @return self
     */
    public function setCarouselMaterialList(?array $carouselMaterialList): self
    {
        $this->carouselMaterialList = $carouselMaterialList;
        return $this;
    }

    /**
     * project_materials.component_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsComponentMaterialListInner[]
     */
    public function getComponentMaterialList(): ?array
    {
        return $this->componentMaterialList;
    }

    /**
     * project_materials.component_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsComponentMaterialListInner[] $componentMaterialList
     * @return self
     */
    public function setComponentMaterialList(?array $componentMaterialList): self
    {
        $this->componentMaterialList = $componentMaterialList;
        return $this;
    }

    /**
     * project_materials.dpa_image_mode 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode[]
     */
    public function getDpaImageMode(): ?array
    {
        return $this->dpaImageMode;
    }

    /**
     * project_materials.dpa_image_mode 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode[] $dpaImageMode
     * @return self
     */
    public function setDpaImageMode(?array $dpaImageMode): self
    {
        $this->dpaImageMode = $dpaImageMode;
        return $this;
    }

    /**
     * project_materials.external_url_field 参数
     * @return string
     */
    public function getExternalUrlField(): ?string
    {
        return $this->externalUrlField;
    }

    /**
     * project_materials.external_url_field 参数
     * @param string $externalUrlField
     * @return self
     */
    public function setExternalUrlField(?string $externalUrlField): self
    {
        $this->externalUrlField = $externalUrlField;
        return $this;
    }

    /**
     * project_materials.external_url_material_list 列表
     * @return string[]
     */
    public function getExternalUrlMaterialList(): ?array
    {
        return $this->externalUrlMaterialList;
    }

    /**
     * project_materials.external_url_material_list 列表
     * @param string[] $externalUrlMaterialList
     * @return self
     */
    public function setExternalUrlMaterialList(?array $externalUrlMaterialList): self
    {
        $this->externalUrlMaterialList = $externalUrlMaterialList;
        return $this;
    }

    /**
     * project_materials.external_url_params 参数
     * @return string
     */
    public function getExternalUrlParams(): ?string
    {
        return $this->externalUrlParams;
    }

    /**
     * project_materials.external_url_params 参数
     * @param string $externalUrlParams
     * @return self
     */
    public function setExternalUrlParams(?string $externalUrlParams): self
    {
        $this->externalUrlParams = $externalUrlParams;
        return $this;
    }

    /**
     * project_materials.image_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsImageMaterialListInner[]
     */
    public function getImageMaterialList(): ?array
    {
        return $this->imageMaterialList;
    }

    /**
     * project_materials.image_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsImageMaterialListInner[] $imageMaterialList
     * @return self
     */
    public function setImageMaterialList(?array $imageMaterialList): self
    {
        $this->imageMaterialList = $imageMaterialList;
        return $this;
    }

    /**
     * project_materials.instant_play_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsInstantPlayMaterialListInner[]
     */
    public function getInstantPlayMaterialList(): ?array
    {
        return $this->instantPlayMaterialList;
    }

    /**
     * project_materials.instant_play_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsInstantPlayMaterialListInner[] $instantPlayMaterialList
     * @return self
     */
    public function setInstantPlayMaterialList(?array $instantPlayMaterialList): self
    {
        $this->instantPlayMaterialList = $instantPlayMaterialList;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo
     */
    public function getMiniProgramInfo(): ?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo
    {
        return $this->miniProgramInfo;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo $miniProgramInfo
     * @return self
     */
    public function setMiniProgramInfo(?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo $miniProgramInfo): self
    {
        $this->miniProgramInfo = $miniProgramInfo;
        return $this;
    }

    /**
     * project_materials.open_url 参数
     * @return string
     */
    public function getOpenUrl(): ?string
    {
        return $this->openUrl;
    }

    /**
     * project_materials.open_url 参数
     * @param string $openUrl
     * @return self
     */
    public function setOpenUrl(?string $openUrl): self
    {
        $this->openUrl = $openUrl;
        return $this;
    }

    /**
     * project_materials.open_url_field 参数
     * @return string
     */
    public function getOpenUrlField(): ?string
    {
        return $this->openUrlField;
    }

    /**
     * project_materials.open_url_field 参数
     * @param string $openUrlField
     * @return self
     */
    public function setOpenUrlField(?string $openUrlField): self
    {
        $this->openUrlField = $openUrlField;
        return $this;
    }

    /**
     * project_materials.open_url_params 参数
     * @return string
     */
    public function getOpenUrlParams(): ?string
    {
        return $this->openUrlParams;
    }

    /**
     * project_materials.open_url_params 参数
     * @param string $openUrlParams
     * @return self
     */
    public function setOpenUrlParams(?string $openUrlParams): self
    {
        $this->openUrlParams = $openUrlParams;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType
     */
    public function getOpenUrlType(): ?string
    {
        return $this->openUrlType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType $openUrlType
     * @return self
     */
    public function setOpenUrlType(?string $openUrlType): self
    {
        $this->openUrlType = $openUrlType;
        return $this;
    }

    /**
     * project_materials.open_urls 列表
     * @return string[]
     */
    public function getOpenUrls(): ?array
    {
        return $this->openUrls;
    }

    /**
     * project_materials.open_urls 列表
     * @param string[] $openUrls
     * @return self
     */
    public function setOpenUrls(?array $openUrls): self
    {
        $this->openUrls = $openUrls;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOriginalVideoTitle
     */
    public function getOriginalVideoTitle(): ?string
    {
        return $this->originalVideoTitle;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsOriginalVideoTitle $originalVideoTitle
     * @return self
     */
    public function setOriginalVideoTitle(?string $originalVideoTitle): self
    {
        $this->originalVideoTitle = $originalVideoTitle;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsParamsType
     */
    public function getParamsType(): ?string
    {
        return $this->paramsType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsParamsType $paramsType
     * @return self
     */
    public function setParamsType(?string $paramsType): self
    {
        $this->paramsType = $paramsType;
        return $this;
    }

    /**
     * project_materials.playlet_series_url_list 列表
     * @return string[]
     */
    public function getPlayletSeriesUrlList(): ?array
    {
        return $this->playletSeriesUrlList;
    }

    /**
     * project_materials.playlet_series_url_list 列表
     * @param string[] $playletSeriesUrlList
     * @return self
     */
    public function setPlayletSeriesUrlList(?array $playletSeriesUrlList): self
    {
        $this->playletSeriesUrlList = $playletSeriesUrlList;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo
     */
    public function getProductInfo(): ?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo
    {
        return $this->productInfo;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo $productInfo
     * @return self
     */
    public function setProductInfo(?\Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo $productInfo): self
    {
        $this->productInfo = $productInfo;
        return $this;
    }

    /**
     * project_materials.source 参数
     * @return string
     */
    public function getSource(): ?string
    {
        return $this->source;
    }

    /**
     * project_materials.source 参数
     * @param string $source
     * @return self
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;
        return $this;
    }

    /**
     * project_materials.title_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTitleMaterialListInner[]
     */
    public function getTitleMaterialList(): ?array
    {
        return $this->titleMaterialList;
    }

    /**
     * project_materials.title_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTitleMaterialListInner[] $titleMaterialList
     * @return self
     */
    public function setTitleMaterialList(?array $titleMaterialList): self
    {
        $this->titleMaterialList = $titleMaterialList;
        return $this;
    }

    /**
     * project_materials.trial_play_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTrialPlayMaterialListInner[]
     */
    public function getTrialPlayMaterialList(): ?array
    {
        return $this->trialPlayMaterialList;
    }

    /**
     * project_materials.trial_play_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTrialPlayMaterialListInner[] $trialPlayMaterialList
     * @return self
     */
    public function setTrialPlayMaterialList(?array $trialPlayMaterialList): self
    {
        $this->trialPlayMaterialList = $trialPlayMaterialList;
        return $this;
    }

    /**
     * project_materials.ulink_url 参数
     * @return string
     */
    public function getUlinkUrl(): ?string
    {
        return $this->ulinkUrl;
    }

    /**
     * project_materials.ulink_url 参数
     * @param string $ulinkUrl
     * @return self
     */
    public function setUlinkUrl(?string $ulinkUrl): self
    {
        $this->ulinkUrl = $ulinkUrl;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsUlinkUrlType
     */
    public function getUlinkUrlType(): ?string
    {
        return $this->ulinkUrlType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ProjectMaterialsUlinkUrlType $ulinkUrlType
     * @return self
     */
    public function setUlinkUrlType(?string $ulinkUrlType): self
    {
        $this->ulinkUrlType = $ulinkUrlType;
        return $this;
    }

    /**
     * project_materials.video_material_list 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsVideoMaterialListInner[]
     */
    public function getVideoMaterialList(): ?array
    {
        return $this->videoMaterialList;
    }

    /**
     * project_materials.video_material_list 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsVideoMaterialListInner[] $videoMaterialList
     * @return self
     */
    public function setVideoMaterialList(?array $videoMaterialList): self
    {
        $this->videoMaterialList = $videoMaterialList;
        return $this;
    }

    /**
     * project_materials.web_url_material_list 列表
     * @return string[]
     */
    public function getWebUrlMaterialList(): ?array
    {
        return $this->webUrlMaterialList;
    }

    /**
     * project_materials.web_url_material_list 列表
     * @param string[] $webUrlMaterialList
     * @return self
     */
    public function setWebUrlMaterialList(?array $webUrlMaterialList): self
    {
        $this->webUrlMaterialList = $webUrlMaterialList;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->anchorMaterialList !== null) {
            $result['anchor_material_list'] = $this->anchorMaterialList;
        }
        if ($this->anchorRelatedType !== null) {
            $result['anchor_related_type'] = $this->anchorRelatedType;
        }
        if ($this->callToActionButtons !== null) {
            $result['call_to_action_buttons'] = $this->callToActionButtons;
        }
        if ($this->carouselMaterialList !== null) {
            $result['carousel_material_list'] = $this->carouselMaterialList;
        }
        if ($this->componentMaterialList !== null) {
            $result['component_material_list'] = $this->componentMaterialList;
        }
        if ($this->dpaImageMode !== null) {
            $result['dpa_image_mode'] = $this->dpaImageMode;
        }
        if ($this->externalUrlField !== null) {
            $result['external_url_field'] = $this->externalUrlField;
        }
        if ($this->externalUrlMaterialList !== null) {
            $result['external_url_material_list'] = $this->externalUrlMaterialList;
        }
        if ($this->externalUrlParams !== null) {
            $result['external_url_params'] = $this->externalUrlParams;
        }
        if ($this->imageMaterialList !== null) {
            $result['image_material_list'] = $this->imageMaterialList;
        }
        if ($this->instantPlayMaterialList !== null) {
            $result['instant_play_material_list'] = $this->instantPlayMaterialList;
        }
        if ($this->miniProgramInfo !== null) {
            $result['mini_program_info'] = $this->miniProgramInfo;
        }
        if ($this->openUrl !== null) {
            $result['open_url'] = $this->openUrl;
        }
        if ($this->openUrlField !== null) {
            $result['open_url_field'] = $this->openUrlField;
        }
        if ($this->openUrlParams !== null) {
            $result['open_url_params'] = $this->openUrlParams;
        }
        if ($this->openUrlType !== null) {
            $result['open_url_type'] = $this->openUrlType;
        }
        if ($this->openUrls !== null) {
            $result['open_urls'] = $this->openUrls;
        }
        if ($this->originalVideoTitle !== null) {
            $result['original_video_title'] = $this->originalVideoTitle;
        }
        if ($this->paramsType !== null) {
            $result['params_type'] = $this->paramsType;
        }
        if ($this->playletSeriesUrlList !== null) {
            $result['playlet_series_url_list'] = $this->playletSeriesUrlList;
        }
        if ($this->productInfo !== null) {
            $result['product_info'] = $this->productInfo;
        }
        if ($this->source !== null) {
            $result['source'] = $this->source;
        }
        if ($this->titleMaterialList !== null) {
            $result['title_material_list'] = $this->titleMaterialList;
        }
        if ($this->trialPlayMaterialList !== null) {
            $result['trial_play_material_list'] = $this->trialPlayMaterialList;
        }
        if ($this->ulinkUrl !== null) {
            $result['ulink_url'] = $this->ulinkUrl;
        }
        if ($this->ulinkUrlType !== null) {
            $result['ulink_url_type'] = $this->ulinkUrlType;
        }
        if ($this->videoMaterialList !== null) {
            $result['video_material_list'] = $this->videoMaterialList;
        }
        if ($this->webUrlMaterialList !== null) {
            $result['web_url_material_list'] = $this->webUrlMaterialList;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['anchor_material_list'] ?? null) !== null && is_array($v)) {
            $obj->anchorMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsAnchorMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['anchor_related_type'] ?? null) !== null) {
            $obj->anchorRelatedType = (string) $v;
        }
        if (($v = $data['call_to_action_buttons'] ?? null) !== null && is_array($v)) {
            $obj->callToActionButtons = $v;
        }
        if (($v = $data['carousel_material_list'] ?? null) !== null && is_array($v)) {
            $obj->carouselMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsCarouselMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['component_material_list'] ?? null) !== null && is_array($v)) {
            $obj->componentMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsComponentMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['dpa_image_mode'] ?? null) !== null && is_array($v)) {
            $obj->dpaImageMode = $v;
        }
        if (($v = $data['external_url_field'] ?? null) !== null) {
            $obj->externalUrlField = (string) $v;
        }
        if (($v = $data['external_url_material_list'] ?? null) !== null && is_array($v)) {
            $obj->externalUrlMaterialList = $v;
        }
        if (($v = $data['external_url_params'] ?? null) !== null) {
            $obj->externalUrlParams = (string) $v;
        }
        if (($v = $data['image_material_list'] ?? null) !== null && is_array($v)) {
            $obj->imageMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsImageMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['instant_play_material_list'] ?? null) !== null && is_array($v)) {
            $obj->instantPlayMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsInstantPlayMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['mini_program_info'] ?? null) !== null && is_array($v)) {
            $obj->miniProgramInfo = \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo::fromArray($v);
        }
        if (($v = $data['open_url'] ?? null) !== null) {
            $obj->openUrl = (string) $v;
        }
        if (($v = $data['open_url_field'] ?? null) !== null) {
            $obj->openUrlField = (string) $v;
        }
        if (($v = $data['open_url_params'] ?? null) !== null) {
            $obj->openUrlParams = (string) $v;
        }
        if (($v = $data['open_url_type'] ?? null) !== null) {
            $obj->openUrlType = (string) $v;
        }
        if (($v = $data['open_urls'] ?? null) !== null && is_array($v)) {
            $obj->openUrls = $v;
        }
        if (($v = $data['original_video_title'] ?? null) !== null) {
            $obj->originalVideoTitle = (string) $v;
        }
        if (($v = $data['params_type'] ?? null) !== null) {
            $obj->paramsType = (string) $v;
        }
        if (($v = $data['playlet_series_url_list'] ?? null) !== null && is_array($v)) {
            $obj->playletSeriesUrlList = $v;
        }
        if (($v = $data['product_info'] ?? null) !== null && is_array($v)) {
            $obj->productInfo = \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsProductInfo::fromArray($v);
        }
        if (($v = $data['source'] ?? null) !== null) {
            $obj->source = (string) $v;
        }
        if (($v = $data['title_material_list'] ?? null) !== null && is_array($v)) {
            $obj->titleMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTitleMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['trial_play_material_list'] ?? null) !== null && is_array($v)) {
            $obj->trialPlayMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsTrialPlayMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['ulink_url'] ?? null) !== null) {
            $obj->ulinkUrl = (string) $v;
        }
        if (($v = $data['ulink_url_type'] ?? null) !== null) {
            $obj->ulinkUrlType = (string) $v;
        }
        if (($v = $data['video_material_list'] ?? null) !== null && is_array($v)) {
            $obj->videoMaterialList = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestProjectMaterialsVideoMaterialListInner::fromArray($vv), $v);
        }
        if (($v = $data['web_url_material_list'] ?? null) !== null && is_array($v)) {
            $obj->webUrlMaterialList = $v;
        }
        return $obj;
    }
}
