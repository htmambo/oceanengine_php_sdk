<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30RequestAudience implements \JsonSerializable
{
    /**
     * audience.ac 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAc[]
     */
    protected ?array $ac = null;

    /**
     * audience.action_categories 列表
     * @var int[]
     */
    protected ?array $actionCategories = null;

    /**
     * audience.action_days 参数
     * @var int
     */
    protected ?int $actionDays = null;

    /**
     * audience.action_words 列表
     * @var int[]
     */
    protected ?array $actionWords = null;

    /**
     * audience.age 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAge[]
     */
    protected ?array $age = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAndroidOsv
     */
    protected ?string $androidOsv = null;

    /**
     * audience.auto_extend_targets 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAutoExtendTargets[]
     */
    protected ?array $autoExtendTargets = null;

    /**
     * 运营商定向
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrier[]
     */
    protected ?array $carrier = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize
     */
    protected ?string $carrierRegionOptimize = null;

    /**
     * audience.city 列表
     * @var int[]
     */
    protected ?array $city = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceConvertedTimeDuration
     */
    protected ?string $convertedTimeDuration = null;

    /**
     * audience.device_brand 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceBrand[]
     */
    protected ?array $deviceBrand = null;

    /**
     * audience.device_type 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceType[]
     */
    protected ?array $deviceType = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDistrict
     */
    protected ?string $district = null;

    /**
     * DPA 定向条件
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceDpaProductTargetInner[]
     */
    protected ?array $dpaProductTarget = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType
     */
    protected ?string $dpaRtaRecommendType = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaSwitch
     */
    protected ?string $dpaRtaSwitch = null;

    /**
     * audience.exclude_flow_package 列表
     * @var int[]
     */
    protected ?array $excludeFlowPackage = null;

    /**
     * audience.filter_event 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterEvent[]
     */
    protected ?array $filterEvent = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterOwnAwemeFans
     */
    protected ?string $filterOwnAwemeFans = null;

    /**
     * audience.flow_package 列表
     * @var int[]
     */
    protected ?array $flowPackage = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceGender
     */
    protected ?string $gender = null;

    /**
     * audience.geolocation 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceGeolocationInner[]
     */
    protected ?array $geolocation = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHarmonyOsv
     */
    protected ?string $harmonyOsv = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfConverted
     */
    protected ?string $hideIfConverted = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfExists
     */
    protected ?string $hideIfExists = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceInterestActionMode
     */
    protected ?string $interestActionMode = null;

    /**
     * audience.interest_categories 列表
     * @var int[]
     */
    protected ?array $interestCategories = null;

    /**
     * audience.interest_words 列表
     * @var int[]
     */
    protected ?array $interestWords = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceIosOsv
     */
    protected ?string $iosOsv = null;

    /**
     * audience.launch_price 列表
     * @var int[]
     */
    protected ?array $launchPrice = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceLocationType
     */
    protected ?string $locationType = null;

    /**
     * audience.platform 列表
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudiencePlatform[]
     */
    protected ?array $platform = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceReactivationSwitch
     */
    protected ?string $reactivationSwitch = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceRegionRecommend
     */
    protected ?string $regionRecommend = null;

    /**
     * audience.region_version 参数
     * @var string
     */
    protected ?string $regionVersion = null;

    /**
     * audience.retargeting_tags_exclude 列表
     * @var int[]
     */
    protected ?array $retargetingTagsExclude = null;

    /**
     * audience.retargeting_tags_include 列表
     * @var int[]
     */
    protected ?array $retargetingTagsInclude = null;

    /**
     * audience.rta_id 参数
     * @var int
     */
    protected ?int $rtaId = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSmartExtend
     */
    protected ?string $smartExtend = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSuperiorPopularityType
     */
    protected ?string $superiorPopularityType = null;

    /**
     * audience.ac 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAc[]
     */
    public function getAc(): ?array
    {
        return $this->ac;
    }

    /**
     * audience.ac 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAc[] $ac
     * @return self
     */
    public function setAc(?array $ac): self
    {
        $this->ac = $ac;
        return $this;
    }

    /**
     * audience.action_categories 列表
     * @return int[]
     */
    public function getActionCategories(): ?array
    {
        return $this->actionCategories;
    }

    /**
     * audience.action_categories 列表
     * @param int[] $actionCategories
     * @return self
     */
    public function setActionCategories(?array $actionCategories): self
    {
        $this->actionCategories = $actionCategories;
        return $this;
    }

    /**
     * audience.action_days 参数
     * @return int
     */
    public function getActionDays(): ?int
    {
        return $this->actionDays;
    }

    /**
     * audience.action_days 参数
     * @param int $actionDays
     * @return self
     */
    public function setActionDays(?int $actionDays): self
    {
        $this->actionDays = $actionDays;
        return $this;
    }

    /**
     * audience.action_words 列表
     * @return int[]
     */
    public function getActionWords(): ?array
    {
        return $this->actionWords;
    }

    /**
     * audience.action_words 列表
     * @param int[] $actionWords
     * @return self
     */
    public function setActionWords(?array $actionWords): self
    {
        $this->actionWords = $actionWords;
        return $this;
    }

    /**
     * audience.age 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAge[]
     */
    public function getAge(): ?array
    {
        return $this->age;
    }

    /**
     * audience.age 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAge[] $age
     * @return self
     */
    public function setAge(?array $age): self
    {
        $this->age = $age;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAndroidOsv
     */
    public function getAndroidOsv(): ?string
    {
        return $this->androidOsv;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAndroidOsv $androidOsv
     * @return self
     */
    public function setAndroidOsv(?string $androidOsv): self
    {
        $this->androidOsv = $androidOsv;
        return $this;
    }

    /**
     * audience.auto_extend_targets 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAutoExtendTargets[]
     */
    public function getAutoExtendTargets(): ?array
    {
        return $this->autoExtendTargets;
    }

    /**
     * audience.auto_extend_targets 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceAutoExtendTargets[] $autoExtendTargets
     * @return self
     */
    public function setAutoExtendTargets(?array $autoExtendTargets): self
    {
        $this->autoExtendTargets = $autoExtendTargets;
        return $this;
    }

    /**
     * 运营商定向
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrier[]
     */
    public function getCarrier(): ?array
    {
        return $this->carrier;
    }

    /**
     * 运营商定向
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrier[] $carrier
     * @return self
     */
    public function setCarrier(?array $carrier): self
    {
        $this->carrier = $carrier;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize
     */
    public function getCarrierRegionOptimize(): ?string
    {
        return $this->carrierRegionOptimize;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize $carrierRegionOptimize
     * @return self
     */
    public function setCarrierRegionOptimize(?string $carrierRegionOptimize): self
    {
        $this->carrierRegionOptimize = $carrierRegionOptimize;
        return $this;
    }

    /**
     * audience.city 列表
     * @return int[]
     */
    public function getCity(): ?array
    {
        return $this->city;
    }

    /**
     * audience.city 列表
     * @param int[] $city
     * @return self
     */
    public function setCity(?array $city): self
    {
        $this->city = $city;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceConvertedTimeDuration
     */
    public function getConvertedTimeDuration(): ?string
    {
        return $this->convertedTimeDuration;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceConvertedTimeDuration $convertedTimeDuration
     * @return self
     */
    public function setConvertedTimeDuration(?string $convertedTimeDuration): self
    {
        $this->convertedTimeDuration = $convertedTimeDuration;
        return $this;
    }

    /**
     * audience.device_brand 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceBrand[]
     */
    public function getDeviceBrand(): ?array
    {
        return $this->deviceBrand;
    }

    /**
     * audience.device_brand 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceBrand[] $deviceBrand
     * @return self
     */
    public function setDeviceBrand(?array $deviceBrand): self
    {
        $this->deviceBrand = $deviceBrand;
        return $this;
    }

    /**
     * audience.device_type 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceType[]
     */
    public function getDeviceType(): ?array
    {
        return $this->deviceType;
    }

    /**
     * audience.device_type 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDeviceType[] $deviceType
     * @return self
     */
    public function setDeviceType(?array $deviceType): self
    {
        $this->deviceType = $deviceType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDistrict
     */
    public function getDistrict(): ?string
    {
        return $this->district;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDistrict $district
     * @return self
     */
    public function setDistrict(?string $district): self
    {
        $this->district = $district;
        return $this;
    }

    /**
     * DPA 定向条件
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceDpaProductTargetInner[]
     */
    public function getDpaProductTarget(): ?array
    {
        return $this->dpaProductTarget;
    }

    /**
     * DPA 定向条件
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceDpaProductTargetInner[] $dpaProductTarget
     * @return self
     */
    public function setDpaProductTarget(?array $dpaProductTarget): self
    {
        $this->dpaProductTarget = $dpaProductTarget;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType
     */
    public function getDpaRtaRecommendType(): ?string
    {
        return $this->dpaRtaRecommendType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType $dpaRtaRecommendType
     * @return self
     */
    public function setDpaRtaRecommendType(?string $dpaRtaRecommendType): self
    {
        $this->dpaRtaRecommendType = $dpaRtaRecommendType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaSwitch
     */
    public function getDpaRtaSwitch(): ?string
    {
        return $this->dpaRtaSwitch;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceDpaRtaSwitch $dpaRtaSwitch
     * @return self
     */
    public function setDpaRtaSwitch(?string $dpaRtaSwitch): self
    {
        $this->dpaRtaSwitch = $dpaRtaSwitch;
        return $this;
    }

    /**
     * audience.exclude_flow_package 列表
     * @return int[]
     */
    public function getExcludeFlowPackage(): ?array
    {
        return $this->excludeFlowPackage;
    }

    /**
     * audience.exclude_flow_package 列表
     * @param int[] $excludeFlowPackage
     * @return self
     */
    public function setExcludeFlowPackage(?array $excludeFlowPackage): self
    {
        $this->excludeFlowPackage = $excludeFlowPackage;
        return $this;
    }

    /**
     * audience.filter_event 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterEvent[]
     */
    public function getFilterEvent(): ?array
    {
        return $this->filterEvent;
    }

    /**
     * audience.filter_event 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterEvent[] $filterEvent
     * @return self
     */
    public function setFilterEvent(?array $filterEvent): self
    {
        $this->filterEvent = $filterEvent;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterOwnAwemeFans
     */
    public function getFilterOwnAwemeFans(): ?string
    {
        return $this->filterOwnAwemeFans;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceFilterOwnAwemeFans $filterOwnAwemeFans
     * @return self
     */
    public function setFilterOwnAwemeFans(?string $filterOwnAwemeFans): self
    {
        $this->filterOwnAwemeFans = $filterOwnAwemeFans;
        return $this;
    }

    /**
     * audience.flow_package 列表
     * @return int[]
     */
    public function getFlowPackage(): ?array
    {
        return $this->flowPackage;
    }

    /**
     * audience.flow_package 列表
     * @param int[] $flowPackage
     * @return self
     */
    public function setFlowPackage(?array $flowPackage): self
    {
        $this->flowPackage = $flowPackage;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceGender
     */
    public function getGender(): ?string
    {
        return $this->gender;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceGender $gender
     * @return self
     */
    public function setGender(?string $gender): self
    {
        $this->gender = $gender;
        return $this;
    }

    /**
     * audience.geolocation 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceGeolocationInner[]
     */
    public function getGeolocation(): ?array
    {
        return $this->geolocation;
    }

    /**
     * audience.geolocation 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceGeolocationInner[] $geolocation
     * @return self
     */
    public function setGeolocation(?array $geolocation): self
    {
        $this->geolocation = $geolocation;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHarmonyOsv
     */
    public function getHarmonyOsv(): ?string
    {
        return $this->harmonyOsv;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHarmonyOsv $harmonyOsv
     * @return self
     */
    public function setHarmonyOsv(?string $harmonyOsv): self
    {
        $this->harmonyOsv = $harmonyOsv;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfConverted
     */
    public function getHideIfConverted(): ?string
    {
        return $this->hideIfConverted;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfConverted $hideIfConverted
     * @return self
     */
    public function setHideIfConverted(?string $hideIfConverted): self
    {
        $this->hideIfConverted = $hideIfConverted;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfExists
     */
    public function getHideIfExists(): ?string
    {
        return $this->hideIfExists;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceHideIfExists $hideIfExists
     * @return self
     */
    public function setHideIfExists(?string $hideIfExists): self
    {
        $this->hideIfExists = $hideIfExists;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceInterestActionMode
     */
    public function getInterestActionMode(): ?string
    {
        return $this->interestActionMode;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceInterestActionMode $interestActionMode
     * @return self
     */
    public function setInterestActionMode(?string $interestActionMode): self
    {
        $this->interestActionMode = $interestActionMode;
        return $this;
    }

    /**
     * audience.interest_categories 列表
     * @return int[]
     */
    public function getInterestCategories(): ?array
    {
        return $this->interestCategories;
    }

    /**
     * audience.interest_categories 列表
     * @param int[] $interestCategories
     * @return self
     */
    public function setInterestCategories(?array $interestCategories): self
    {
        $this->interestCategories = $interestCategories;
        return $this;
    }

    /**
     * audience.interest_words 列表
     * @return int[]
     */
    public function getInterestWords(): ?array
    {
        return $this->interestWords;
    }

    /**
     * audience.interest_words 列表
     * @param int[] $interestWords
     * @return self
     */
    public function setInterestWords(?array $interestWords): self
    {
        $this->interestWords = $interestWords;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceIosOsv
     */
    public function getIosOsv(): ?string
    {
        return $this->iosOsv;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceIosOsv $iosOsv
     * @return self
     */
    public function setIosOsv(?string $iosOsv): self
    {
        $this->iosOsv = $iosOsv;
        return $this;
    }

    /**
     * audience.launch_price 列表
     * @return int[]
     */
    public function getLaunchPrice(): ?array
    {
        return $this->launchPrice;
    }

    /**
     * audience.launch_price 列表
     * @param int[] $launchPrice
     * @return self
     */
    public function setLaunchPrice(?array $launchPrice): self
    {
        $this->launchPrice = $launchPrice;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceLocationType
     */
    public function getLocationType(): ?string
    {
        return $this->locationType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceLocationType $locationType
     * @return self
     */
    public function setLocationType(?string $locationType): self
    {
        $this->locationType = $locationType;
        return $this;
    }

    /**
     * audience.platform 列表
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudiencePlatform[]
     */
    public function getPlatform(): ?array
    {
        return $this->platform;
    }

    /**
     * audience.platform 列表
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudiencePlatform[] $platform
     * @return self
     */
    public function setPlatform(?array $platform): self
    {
        $this->platform = $platform;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceReactivationSwitch
     */
    public function getReactivationSwitch(): ?string
    {
        return $this->reactivationSwitch;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceReactivationSwitch $reactivationSwitch
     * @return self
     */
    public function setReactivationSwitch(?string $reactivationSwitch): self
    {
        $this->reactivationSwitch = $reactivationSwitch;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceRegionRecommend
     */
    public function getRegionRecommend(): ?string
    {
        return $this->regionRecommend;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceRegionRecommend $regionRecommend
     * @return self
     */
    public function setRegionRecommend(?string $regionRecommend): self
    {
        $this->regionRecommend = $regionRecommend;
        return $this;
    }

    /**
     * audience.region_version 参数
     * @return string
     */
    public function getRegionVersion(): ?string
    {
        return $this->regionVersion;
    }

    /**
     * audience.region_version 参数
     * @param string $regionVersion
     * @return self
     */
    public function setRegionVersion(?string $regionVersion): self
    {
        $this->regionVersion = $regionVersion;
        return $this;
    }

    /**
     * audience.retargeting_tags_exclude 列表
     * @return int[]
     */
    public function getRetargetingTagsExclude(): ?array
    {
        return $this->retargetingTagsExclude;
    }

    /**
     * audience.retargeting_tags_exclude 列表
     * @param int[] $retargetingTagsExclude
     * @return self
     */
    public function setRetargetingTagsExclude(?array $retargetingTagsExclude): self
    {
        $this->retargetingTagsExclude = $retargetingTagsExclude;
        return $this;
    }

    /**
     * audience.retargeting_tags_include 列表
     * @return int[]
     */
    public function getRetargetingTagsInclude(): ?array
    {
        return $this->retargetingTagsInclude;
    }

    /**
     * audience.retargeting_tags_include 列表
     * @param int[] $retargetingTagsInclude
     * @return self
     */
    public function setRetargetingTagsInclude(?array $retargetingTagsInclude): self
    {
        $this->retargetingTagsInclude = $retargetingTagsInclude;
        return $this;
    }

    /**
     * audience.rta_id 参数
     * @return int
     */
    public function getRtaId(): ?int
    {
        return $this->rtaId;
    }

    /**
     * audience.rta_id 参数
     * @param int $rtaId
     * @return self
     */
    public function setRtaId(?int $rtaId): self
    {
        $this->rtaId = $rtaId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSmartExtend
     */
    public function getSmartExtend(): ?string
    {
        return $this->smartExtend;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSmartExtend $smartExtend
     * @return self
     */
    public function setSmartExtend(?string $smartExtend): self
    {
        $this->smartExtend = $smartExtend;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSuperiorPopularityType
     */
    public function getSuperiorPopularityType(): ?string
    {
        return $this->superiorPopularityType;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30AudienceSuperiorPopularityType $superiorPopularityType
     * @return self
     */
    public function setSuperiorPopularityType(?string $superiorPopularityType): self
    {
        $this->superiorPopularityType = $superiorPopularityType;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->ac !== null) {
            $result['ac'] = $this->ac;
        }
        if ($this->actionCategories !== null) {
            $result['action_categories'] = $this->actionCategories;
        }
        if ($this->actionDays !== null) {
            $result['action_days'] = $this->actionDays;
        }
        if ($this->actionWords !== null) {
            $result['action_words'] = $this->actionWords;
        }
        if ($this->age !== null) {
            $result['age'] = $this->age;
        }
        if ($this->androidOsv !== null) {
            $result['android_osv'] = $this->androidOsv;
        }
        if ($this->autoExtendTargets !== null) {
            $result['auto_extend_targets'] = $this->autoExtendTargets;
        }
        if ($this->carrier !== null) {
            $result['carrier'] = $this->carrier;
        }
        if ($this->carrierRegionOptimize !== null) {
            $result['carrier_region_optimize'] = $this->carrierRegionOptimize;
        }
        if ($this->city !== null) {
            $result['city'] = $this->city;
        }
        if ($this->convertedTimeDuration !== null) {
            $result['converted_time_duration'] = $this->convertedTimeDuration;
        }
        if ($this->deviceBrand !== null) {
            $result['device_brand'] = $this->deviceBrand;
        }
        if ($this->deviceType !== null) {
            $result['device_type'] = $this->deviceType;
        }
        if ($this->district !== null) {
            $result['district'] = $this->district;
        }
        if ($this->dpaProductTarget !== null) {
            $result['dpa_product_target'] = $this->dpaProductTarget;
        }
        if ($this->dpaRtaRecommendType !== null) {
            $result['dpa_rta_recommend_type'] = $this->dpaRtaRecommendType;
        }
        if ($this->dpaRtaSwitch !== null) {
            $result['dpa_rta_switch'] = $this->dpaRtaSwitch;
        }
        if ($this->excludeFlowPackage !== null) {
            $result['exclude_flow_package'] = $this->excludeFlowPackage;
        }
        if ($this->filterEvent !== null) {
            $result['filter_event'] = $this->filterEvent;
        }
        if ($this->filterOwnAwemeFans !== null) {
            $result['filter_own_aweme_fans'] = $this->filterOwnAwemeFans;
        }
        if ($this->flowPackage !== null) {
            $result['flow_package'] = $this->flowPackage;
        }
        if ($this->gender !== null) {
            $result['gender'] = $this->gender;
        }
        if ($this->geolocation !== null) {
            $result['geolocation'] = $this->geolocation;
        }
        if ($this->harmonyOsv !== null) {
            $result['harmony_osv'] = $this->harmonyOsv;
        }
        if ($this->hideIfConverted !== null) {
            $result['hide_if_converted'] = $this->hideIfConverted;
        }
        if ($this->hideIfExists !== null) {
            $result['hide_if_exists'] = $this->hideIfExists;
        }
        if ($this->interestActionMode !== null) {
            $result['interest_action_mode'] = $this->interestActionMode;
        }
        if ($this->interestCategories !== null) {
            $result['interest_categories'] = $this->interestCategories;
        }
        if ($this->interestWords !== null) {
            $result['interest_words'] = $this->interestWords;
        }
        if ($this->iosOsv !== null) {
            $result['ios_osv'] = $this->iosOsv;
        }
        if ($this->launchPrice !== null) {
            $result['launch_price'] = $this->launchPrice;
        }
        if ($this->locationType !== null) {
            $result['location_type'] = $this->locationType;
        }
        if ($this->platform !== null) {
            $result['platform'] = $this->platform;
        }
        if ($this->reactivationSwitch !== null) {
            $result['reactivation_switch'] = $this->reactivationSwitch;
        }
        if ($this->regionRecommend !== null) {
            $result['region_recommend'] = $this->regionRecommend;
        }
        if ($this->regionVersion !== null) {
            $result['region_version'] = $this->regionVersion;
        }
        if ($this->retargetingTagsExclude !== null) {
            $result['retargeting_tags_exclude'] = $this->retargetingTagsExclude;
        }
        if ($this->retargetingTagsInclude !== null) {
            $result['retargeting_tags_include'] = $this->retargetingTagsInclude;
        }
        if ($this->rtaId !== null) {
            $result['rta_id'] = $this->rtaId;
        }
        if ($this->smartExtend !== null) {
            $result['smart_extend'] = $this->smartExtend;
        }
        if ($this->superiorPopularityType !== null) {
            $result['superior_popularity_type'] = $this->superiorPopularityType;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['ac'] ?? null) !== null && is_array($v)) {
            $obj->ac = $v;
        }
        if (($v = $data['action_categories'] ?? null) !== null && is_array($v)) {
            $obj->actionCategories = $v;
        }
        if (($v = $data['action_days'] ?? null) !== null) {
            $obj->actionDays = (int) $v;
        }
        if (($v = $data['action_words'] ?? null) !== null && is_array($v)) {
            $obj->actionWords = $v;
        }
        if (($v = $data['age'] ?? null) !== null && is_array($v)) {
            $obj->age = $v;
        }
        if (($v = $data['android_osv'] ?? null) !== null) {
            $obj->androidOsv = (string) $v;
        }
        if (($v = $data['auto_extend_targets'] ?? null) !== null && is_array($v)) {
            $obj->autoExtendTargets = $v;
        }
        if (($v = $data['carrier'] ?? null) !== null && is_array($v)) {
            $obj->carrier = $v;
        }
        if (($v = $data['carrier_region_optimize'] ?? null) !== null) {
            $obj->carrierRegionOptimize = (string) $v;
        }
        if (($v = $data['city'] ?? null) !== null && is_array($v)) {
            $obj->city = $v;
        }
        if (($v = $data['converted_time_duration'] ?? null) !== null) {
            $obj->convertedTimeDuration = (string) $v;
        }
        if (($v = $data['device_brand'] ?? null) !== null && is_array($v)) {
            $obj->deviceBrand = $v;
        }
        if (($v = $data['device_type'] ?? null) !== null && is_array($v)) {
            $obj->deviceType = $v;
        }
        if (($v = $data['district'] ?? null) !== null) {
            $obj->district = (string) $v;
        }
        if (($v = $data['dpa_product_target'] ?? null) !== null && is_array($v)) {
            $obj->dpaProductTarget = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceDpaProductTargetInner::fromArray($vv), $v);
        }
        if (($v = $data['dpa_rta_recommend_type'] ?? null) !== null) {
            $obj->dpaRtaRecommendType = (string) $v;
        }
        if (($v = $data['dpa_rta_switch'] ?? null) !== null) {
            $obj->dpaRtaSwitch = (string) $v;
        }
        if (($v = $data['exclude_flow_package'] ?? null) !== null && is_array($v)) {
            $obj->excludeFlowPackage = $v;
        }
        if (($v = $data['filter_event'] ?? null) !== null && is_array($v)) {
            $obj->filterEvent = $v;
        }
        if (($v = $data['filter_own_aweme_fans'] ?? null) !== null) {
            $obj->filterOwnAwemeFans = (string) $v;
        }
        if (($v = $data['flow_package'] ?? null) !== null && is_array($v)) {
            $obj->flowPackage = $v;
        }
        if (($v = $data['gender'] ?? null) !== null) {
            $obj->gender = (string) $v;
        }
        if (($v = $data['geolocation'] ?? null) !== null && is_array($v)) {
            $obj->geolocation = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckCreateV30RequestAudienceGeolocationInner::fromArray($vv), $v);
        }
        if (($v = $data['harmony_osv'] ?? null) !== null) {
            $obj->harmonyOsv = (string) $v;
        }
        if (($v = $data['hide_if_converted'] ?? null) !== null) {
            $obj->hideIfConverted = (string) $v;
        }
        if (($v = $data['hide_if_exists'] ?? null) !== null) {
            $obj->hideIfExists = (string) $v;
        }
        if (($v = $data['interest_action_mode'] ?? null) !== null) {
            $obj->interestActionMode = (string) $v;
        }
        if (($v = $data['interest_categories'] ?? null) !== null && is_array($v)) {
            $obj->interestCategories = $v;
        }
        if (($v = $data['interest_words'] ?? null) !== null && is_array($v)) {
            $obj->interestWords = $v;
        }
        if (($v = $data['ios_osv'] ?? null) !== null) {
            $obj->iosOsv = (string) $v;
        }
        if (($v = $data['launch_price'] ?? null) !== null && is_array($v)) {
            $obj->launchPrice = $v;
        }
        if (($v = $data['location_type'] ?? null) !== null) {
            $obj->locationType = (string) $v;
        }
        if (($v = $data['platform'] ?? null) !== null && is_array($v)) {
            $obj->platform = $v;
        }
        if (($v = $data['reactivation_switch'] ?? null) !== null) {
            $obj->reactivationSwitch = (string) $v;
        }
        if (($v = $data['region_recommend'] ?? null) !== null) {
            $obj->regionRecommend = (string) $v;
        }
        if (($v = $data['region_version'] ?? null) !== null) {
            $obj->regionVersion = (string) $v;
        }
        if (($v = $data['retargeting_tags_exclude'] ?? null) !== null && is_array($v)) {
            $obj->retargetingTagsExclude = $v;
        }
        if (($v = $data['retargeting_tags_include'] ?? null) !== null && is_array($v)) {
            $obj->retargetingTagsInclude = $v;
        }
        if (($v = $data['rta_id'] ?? null) !== null) {
            $obj->rtaId = (int) $v;
        }
        if (($v = $data['smart_extend'] ?? null) !== null) {
            $obj->smartExtend = (string) $v;
        }
        if (($v = $data['superior_popularity_type'] ?? null) !== null) {
            $obj->superiorPopularityType = (string) $v;
        }
        return $obj;
    }
}
