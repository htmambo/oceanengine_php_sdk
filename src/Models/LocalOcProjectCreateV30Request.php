<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalOcProjectCreateV30Request implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30AdType
     */
    protected ?string $adType = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30AigcDynamicCreativeSwitch
     */
    protected ?string $aigcDynamicCreativeSwitch = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestAudience
     */
    protected ?\Oceanengine\Models\LocalOcProjectCreateV30RequestAudience $audience = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30AutoExtendTraffic
     */
    protected ?string $autoExtendTraffic = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30AutoUpdatePois
     */
    protected ?string $autoUpdatePois = null;

    /**
     * 项目/单元投放主体抖音号 ID，类型为 string，可通过【获取本地推创编可用抖音号】接口获取。仅 marketing_goal=LIVE 时必填；marketing_goal=VIDEO_IMAGE 时选填。传入时 OC 项目写入项目与单元，STD 项目仅写入单元。
     * @var string
     */
    protected ?string $awemeId = null;

    /**
     * 出价（单位：分）
     * @var int
     */
    protected ?int $bid = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30BidType
     */
    protected ?string $bidType = null;

    /**
     * 预算（单位：分）
     * @var int
     */
    protected ?int $budget = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30BudgetMode
     */
    protected ?string $budgetMode = null;

    /**
     * 私信接待抖音号 ID，类型为 string。符合以下任一条件时必填：`local_asset_type` 包含抖音私信页；所选留咨组件包含私信；或所选营销页中至少一个关联组件包含私信。
     * @var string
     */
    protected ?string $consultAwemeUid = null;

    /**
     * 每日投放时长（单位：秒，必须为1800s的整数倍） 仅local_delivery_scene=“EXTERNAL”线索且直播且schedule_type=DAILY_DELIVERY_DURATION时允许传
     * @var int
     */
    protected ?int $dailyDeliverySeconds = null;

    /**
     * 深度优化目标，仅 external_action=CLUE_ACQUISITION 时有效。
     * @var string
     */
    protected ?string $deepExternalAction = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30DeliveryGoal
     */
    protected ?string $deliveryGoal = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30DeliveryPoiMode
     */
    protected ?string $deliveryPoiMode = null;

    /**
     * 结束投放时间 注意：当schedule_type=“START_TO_END”时支持填写该字段
     * @var string
     */
    protected ?string $endTime = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30ExternalAction
     */
    protected ?string $externalAction = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30LiveMaterialType
     */
    protected ?string $liveMaterialType = null;

    /**
     * 本地推广告账户ID
     * @var int
     */
    protected ?int $localAccountId = null;

    /**
     * 营销跳转页列表。仅 `marketing_goal=VIDEO_IMAGE` 时生效且必填；`marketing_goal=LIVE` 时不支持传入。
     * @var \Oceanengine\Models\LocalOcProjectCreateV30LocalAssetType[]
     */
    protected ?array $localAssetType = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30LocalDeliveryScene
     */
    protected ?string $localDeliveryScene = null;

    /**
     * 营销页 ID 列表。当 `local_asset_type` 包含营销页时必填，最多 10 个；不包含营销页时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @var int[]
     */
    protected ?array $marketPageIds = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30MarketingGoal
     */
    protected ?string $marketingGoal = null;

    /**
     * 项目名称，长度是1-50个字（两个英文字符占1个字）
     * @var string
     */
    protected ?string $name = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30OneCampaignMode
     */
    protected ?string $oneCampaignMode = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial
     */
    protected ?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial $proceduralMaterial = null;

    /**
     * 推广商品 ID，可通过【获取可投商品列表】接口查询获取。 填写说明：当 `marketing_goal=VIDEO_IMAGE` 且 `delivery_goal=PRODUCT` 时生效且必填。支持以十进制字符串传入 19 位 ID。
     * @var int
     */
    protected ?int $productId = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30ProjectType
     */
    protected ?string $projectType = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo
     */
    protected ?\Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo $promotionCardInfo = null;

    /**
     * 推广门店 ID 列表。 填写说明：当 `delivery_goal=POI` 且 `delivery_poi_mode=PART` 时生效且必填；`delivery_poi_mode=ALL` 时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @var int[]
     */
    protected ?array $promotionPoiIds = null;

    /**
     * schedule_time
     * @var string
     */
    protected ?string $scheduleTime = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30ScheduleType
     */
    protected ?string $scheduleType = null;

    /**
     * 开始投放时间 注意：当schedule_type=“START_TO_END”/“DELIVERY_7DAY”时支持填写该字段
     * @var string
     */
    protected ?string $startTime = null;

    /**
     * 留咨组件 ID。当 `local_asset_type` 包含门店页或商品页时必填；其他场景按所选落地页能力传入。支持以十进制字符串传入 19 位 ID。
     * @var int
     */
    protected ?int $toolPackId = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectCreateV30ToolSelectionMode
     */
    protected ?string $toolSelectionMode = null;

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30AdType
     */
    public function getAdType(): ?string
    {
        return $this->adType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30AdType $adType
     * @return self
     */
    public function setAdType(?string $adType): self
    {
        $this->adType = $adType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30AigcDynamicCreativeSwitch
     */
    public function getAigcDynamicCreativeSwitch(): ?string
    {
        return $this->aigcDynamicCreativeSwitch;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30AigcDynamicCreativeSwitch $aigcDynamicCreativeSwitch
     * @return self
     */
    public function setAigcDynamicCreativeSwitch(?string $aigcDynamicCreativeSwitch): self
    {
        $this->aigcDynamicCreativeSwitch = $aigcDynamicCreativeSwitch;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestAudience
     */
    public function getAudience(): ?\Oceanengine\Models\LocalOcProjectCreateV30RequestAudience
    {
        return $this->audience;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestAudience $audience
     * @return self
     */
    public function setAudience(?\Oceanengine\Models\LocalOcProjectCreateV30RequestAudience $audience): self
    {
        $this->audience = $audience;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30AutoExtendTraffic
     */
    public function getAutoExtendTraffic(): ?string
    {
        return $this->autoExtendTraffic;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30AutoExtendTraffic $autoExtendTraffic
     * @return self
     */
    public function setAutoExtendTraffic(?string $autoExtendTraffic): self
    {
        $this->autoExtendTraffic = $autoExtendTraffic;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30AutoUpdatePois
     */
    public function getAutoUpdatePois(): ?string
    {
        return $this->autoUpdatePois;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30AutoUpdatePois $autoUpdatePois
     * @return self
     */
    public function setAutoUpdatePois(?string $autoUpdatePois): self
    {
        $this->autoUpdatePois = $autoUpdatePois;
        return $this;
    }

    /**
     * 项目/单元投放主体抖音号 ID，类型为 string，可通过【获取本地推创编可用抖音号】接口获取。仅 marketing_goal=LIVE 时必填；marketing_goal=VIDEO_IMAGE 时选填。传入时 OC 项目写入项目与单元，STD 项目仅写入单元。
     * @return string
     */
    public function getAwemeId(): ?string
    {
        return $this->awemeId;
    }

    /**
     * 项目/单元投放主体抖音号 ID，类型为 string，可通过【获取本地推创编可用抖音号】接口获取。仅 marketing_goal=LIVE 时必填；marketing_goal=VIDEO_IMAGE 时选填。传入时 OC 项目写入项目与单元，STD 项目仅写入单元。
     * @param string $awemeId
     * @return self
     */
    public function setAwemeId(?string $awemeId): self
    {
        $this->awemeId = $awemeId;
        return $this;
    }

    /**
     * 出价（单位：分）
     * @return int
     */
    public function getBid(): ?int
    {
        return $this->bid;
    }

    /**
     * 出价（单位：分）
     * @param int $bid
     * @return self
     */
    public function setBid(?int $bid): self
    {
        $this->bid = $bid;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30BidType
     */
    public function getBidType(): ?string
    {
        return $this->bidType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30BidType $bidType
     * @return self
     */
    public function setBidType(?string $bidType): self
    {
        $this->bidType = $bidType;
        return $this;
    }

    /**
     * 预算（单位：分）
     * @return int
     */
    public function getBudget(): ?int
    {
        return $this->budget;
    }

    /**
     * 预算（单位：分）
     * @param int $budget
     * @return self
     */
    public function setBudget(?int $budget): self
    {
        $this->budget = $budget;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30BudgetMode
     */
    public function getBudgetMode(): ?string
    {
        return $this->budgetMode;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30BudgetMode $budgetMode
     * @return self
     */
    public function setBudgetMode(?string $budgetMode): self
    {
        $this->budgetMode = $budgetMode;
        return $this;
    }

    /**
     * 私信接待抖音号 ID，类型为 string。符合以下任一条件时必填：`local_asset_type` 包含抖音私信页；所选留咨组件包含私信；或所选营销页中至少一个关联组件包含私信。
     * @return string
     */
    public function getConsultAwemeUid(): ?string
    {
        return $this->consultAwemeUid;
    }

    /**
     * 私信接待抖音号 ID，类型为 string。符合以下任一条件时必填：`local_asset_type` 包含抖音私信页；所选留咨组件包含私信；或所选营销页中至少一个关联组件包含私信。
     * @param string $consultAwemeUid
     * @return self
     */
    public function setConsultAwemeUid(?string $consultAwemeUid): self
    {
        $this->consultAwemeUid = $consultAwemeUid;
        return $this;
    }

    /**
     * 每日投放时长（单位：秒，必须为1800s的整数倍） 仅local_delivery_scene=“EXTERNAL”线索且直播且schedule_type=DAILY_DELIVERY_DURATION时允许传
     * @return int
     */
    public function getDailyDeliverySeconds(): ?int
    {
        return $this->dailyDeliverySeconds;
    }

    /**
     * 每日投放时长（单位：秒，必须为1800s的整数倍） 仅local_delivery_scene=“EXTERNAL”线索且直播且schedule_type=DAILY_DELIVERY_DURATION时允许传
     * @param int $dailyDeliverySeconds
     * @return self
     */
    public function setDailyDeliverySeconds(?int $dailyDeliverySeconds): self
    {
        $this->dailyDeliverySeconds = $dailyDeliverySeconds;
        return $this;
    }

    /**
     * 深度优化目标，仅 external_action=CLUE_ACQUISITION 时有效。
     * @return string
     */
    public function getDeepExternalAction(): ?string
    {
        return $this->deepExternalAction;
    }

    /**
     * 深度优化目标，仅 external_action=CLUE_ACQUISITION 时有效。
     * @param string $deepExternalAction
     * @return self
     */
    public function setDeepExternalAction(?string $deepExternalAction): self
    {
        $this->deepExternalAction = $deepExternalAction;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30DeliveryGoal
     */
    public function getDeliveryGoal(): ?string
    {
        return $this->deliveryGoal;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30DeliveryGoal $deliveryGoal
     * @return self
     */
    public function setDeliveryGoal(?string $deliveryGoal): self
    {
        $this->deliveryGoal = $deliveryGoal;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30DeliveryPoiMode
     */
    public function getDeliveryPoiMode(): ?string
    {
        return $this->deliveryPoiMode;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30DeliveryPoiMode $deliveryPoiMode
     * @return self
     */
    public function setDeliveryPoiMode(?string $deliveryPoiMode): self
    {
        $this->deliveryPoiMode = $deliveryPoiMode;
        return $this;
    }

    /**
     * 结束投放时间 注意：当schedule_type=“START_TO_END”时支持填写该字段
     * @return string
     */
    public function getEndTime(): ?string
    {
        return $this->endTime;
    }

    /**
     * 结束投放时间 注意：当schedule_type=“START_TO_END”时支持填写该字段
     * @param string $endTime
     * @return self
     */
    public function setEndTime(?string $endTime): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30ExternalAction
     */
    public function getExternalAction(): ?string
    {
        return $this->externalAction;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30ExternalAction $externalAction
     * @return self
     */
    public function setExternalAction(?string $externalAction): self
    {
        $this->externalAction = $externalAction;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30LiveMaterialType
     */
    public function getLiveMaterialType(): ?string
    {
        return $this->liveMaterialType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30LiveMaterialType $liveMaterialType
     * @return self
     */
    public function setLiveMaterialType(?string $liveMaterialType): self
    {
        $this->liveMaterialType = $liveMaterialType;
        return $this;
    }

    /**
     * 本地推广告账户ID
     * @return int
     */
    public function getLocalAccountId(): ?int
    {
        return $this->localAccountId;
    }

    /**
     * 本地推广告账户ID
     * @param int $localAccountId
     * @return self
     */
    public function setLocalAccountId(?int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 营销跳转页列表。仅 `marketing_goal=VIDEO_IMAGE` 时生效且必填；`marketing_goal=LIVE` 时不支持传入。
     * @return \Oceanengine\Models\LocalOcProjectCreateV30LocalAssetType[]
     */
    public function getLocalAssetType(): ?array
    {
        return $this->localAssetType;
    }

    /**
     * 营销跳转页列表。仅 `marketing_goal=VIDEO_IMAGE` 时生效且必填；`marketing_goal=LIVE` 时不支持传入。
     * @param \Oceanengine\Models\LocalOcProjectCreateV30LocalAssetType[] $localAssetType
     * @return self
     */
    public function setLocalAssetType(?array $localAssetType): self
    {
        $this->localAssetType = $localAssetType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30LocalDeliveryScene
     */
    public function getLocalDeliveryScene(): ?string
    {
        return $this->localDeliveryScene;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30LocalDeliveryScene $localDeliveryScene
     * @return self
     */
    public function setLocalDeliveryScene(?string $localDeliveryScene): self
    {
        $this->localDeliveryScene = $localDeliveryScene;
        return $this;
    }

    /**
     * 营销页 ID 列表。当 `local_asset_type` 包含营销页时必填，最多 10 个；不包含营销页时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @return int[]
     */
    public function getMarketPageIds(): ?array
    {
        return $this->marketPageIds;
    }

    /**
     * 营销页 ID 列表。当 `local_asset_type` 包含营销页时必填，最多 10 个；不包含营销页时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @param int[] $marketPageIds
     * @return self
     */
    public function setMarketPageIds(?array $marketPageIds): self
    {
        $this->marketPageIds = $marketPageIds;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30MarketingGoal
     */
    public function getMarketingGoal(): ?string
    {
        return $this->marketingGoal;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30MarketingGoal $marketingGoal
     * @return self
     */
    public function setMarketingGoal(?string $marketingGoal): self
    {
        $this->marketingGoal = $marketingGoal;
        return $this;
    }

    /**
     * 项目名称，长度是1-50个字（两个英文字符占1个字）
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * 项目名称，长度是1-50个字（两个英文字符占1个字）
     * @param string $name
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30OneCampaignMode
     */
    public function getOneCampaignMode(): ?string
    {
        return $this->oneCampaignMode;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30OneCampaignMode $oneCampaignMode
     * @return self
     */
    public function setOneCampaignMode(?string $oneCampaignMode): self
    {
        $this->oneCampaignMode = $oneCampaignMode;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial
     */
    public function getProceduralMaterial(): ?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial
    {
        return $this->proceduralMaterial;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial $proceduralMaterial
     * @return self
     */
    public function setProceduralMaterial(?\Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial $proceduralMaterial): self
    {
        $this->proceduralMaterial = $proceduralMaterial;
        return $this;
    }

    /**
     * 推广商品 ID，可通过【获取可投商品列表】接口查询获取。 填写说明：当 `marketing_goal=VIDEO_IMAGE` 且 `delivery_goal=PRODUCT` 时生效且必填。支持以十进制字符串传入 19 位 ID。
     * @return int
     */
    public function getProductId(): ?int
    {
        return $this->productId;
    }

    /**
     * 推广商品 ID，可通过【获取可投商品列表】接口查询获取。 填写说明：当 `marketing_goal=VIDEO_IMAGE` 且 `delivery_goal=PRODUCT` 时生效且必填。支持以十进制字符串传入 19 位 ID。
     * @param int $productId
     * @return self
     */
    public function setProductId(?int $productId): self
    {
        $this->productId = $productId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30ProjectType
     */
    public function getProjectType(): ?string
    {
        return $this->projectType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30ProjectType $projectType
     * @return self
     */
    public function setProjectType(?string $projectType): self
    {
        $this->projectType = $projectType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo
     */
    public function getPromotionCardInfo(): ?\Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo
    {
        return $this->promotionCardInfo;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo $promotionCardInfo
     * @return self
     */
    public function setPromotionCardInfo(?\Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo $promotionCardInfo): self
    {
        $this->promotionCardInfo = $promotionCardInfo;
        return $this;
    }

    /**
     * 推广门店 ID 列表。 填写说明：当 `delivery_goal=POI` 且 `delivery_poi_mode=PART` 时生效且必填；`delivery_poi_mode=ALL` 时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @return int[]
     */
    public function getPromotionPoiIds(): ?array
    {
        return $this->promotionPoiIds;
    }

    /**
     * 推广门店 ID 列表。 填写说明：当 `delivery_goal=POI` 且 `delivery_poi_mode=PART` 时生效且必填；`delivery_poi_mode=ALL` 时不支持传入。支持以十进制字符串传入 19 位 ID。
     * @param int[] $promotionPoiIds
     * @return self
     */
    public function setPromotionPoiIds(?array $promotionPoiIds): self
    {
        $this->promotionPoiIds = $promotionPoiIds;
        return $this;
    }

    /**
     * schedule_time
     * @return string
     */
    public function getScheduleTime(): ?string
    {
        return $this->scheduleTime;
    }

    /**
     * schedule_time
     * @param string $scheduleTime
     * @return self
     */
    public function setScheduleTime(?string $scheduleTime): self
    {
        $this->scheduleTime = $scheduleTime;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30ScheduleType
     */
    public function getScheduleType(): ?string
    {
        return $this->scheduleType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30ScheduleType $scheduleType
     * @return self
     */
    public function setScheduleType(?string $scheduleType): self
    {
        $this->scheduleType = $scheduleType;
        return $this;
    }

    /**
     * 开始投放时间 注意：当schedule_type=“START_TO_END”/“DELIVERY_7DAY”时支持填写该字段
     * @return string
     */
    public function getStartTime(): ?string
    {
        return $this->startTime;
    }

    /**
     * 开始投放时间 注意：当schedule_type=“START_TO_END”/“DELIVERY_7DAY”时支持填写该字段
     * @param string $startTime
     * @return self
     */
    public function setStartTime(?string $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    /**
     * 留咨组件 ID。当 `local_asset_type` 包含门店页或商品页时必填；其他场景按所选落地页能力传入。支持以十进制字符串传入 19 位 ID。
     * @return int
     */
    public function getToolPackId(): ?int
    {
        return $this->toolPackId;
    }

    /**
     * 留咨组件 ID。当 `local_asset_type` 包含门店页或商品页时必填；其他场景按所选落地页能力传入。支持以十进制字符串传入 19 位 ID。
     * @param int $toolPackId
     * @return self
     */
    public function setToolPackId(?int $toolPackId): self
    {
        $this->toolPackId = $toolPackId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectCreateV30ToolSelectionMode
     */
    public function getToolSelectionMode(): ?string
    {
        return $this->toolSelectionMode;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectCreateV30ToolSelectionMode $toolSelectionMode
     * @return self
     */
    public function setToolSelectionMode(?string $toolSelectionMode): self
    {
        $this->toolSelectionMode = $toolSelectionMode;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->adType !== null) {
            $result['ad_type'] = $this->adType;
        }
        if ($this->aigcDynamicCreativeSwitch !== null) {
            $result['aigc_dynamic_creative_switch'] = $this->aigcDynamicCreativeSwitch;
        }
        if ($this->audience !== null) {
            $result['audience'] = $this->audience;
        }
        if ($this->autoExtendTraffic !== null) {
            $result['auto_extend_traffic'] = $this->autoExtendTraffic;
        }
        if ($this->autoUpdatePois !== null) {
            $result['auto_update_pois'] = $this->autoUpdatePois;
        }
        if ($this->awemeId !== null) {
            $result['aweme_id'] = $this->awemeId;
        }
        if ($this->bid !== null) {
            $result['bid'] = $this->bid;
        }
        if ($this->bidType !== null) {
            $result['bid_type'] = $this->bidType;
        }
        if ($this->budget !== null) {
            $result['budget'] = $this->budget;
        }
        if ($this->budgetMode !== null) {
            $result['budget_mode'] = $this->budgetMode;
        }
        if ($this->consultAwemeUid !== null) {
            $result['consult_aweme_uid'] = $this->consultAwemeUid;
        }
        if ($this->dailyDeliverySeconds !== null) {
            $result['daily_delivery_seconds'] = $this->dailyDeliverySeconds;
        }
        if ($this->deepExternalAction !== null) {
            $result['deep_external_action'] = $this->deepExternalAction;
        }
        if ($this->deliveryGoal !== null) {
            $result['delivery_goal'] = $this->deliveryGoal;
        }
        if ($this->deliveryPoiMode !== null) {
            $result['delivery_poi_mode'] = $this->deliveryPoiMode;
        }
        if ($this->endTime !== null) {
            $result['end_time'] = $this->endTime;
        }
        if ($this->externalAction !== null) {
            $result['external_action'] = $this->externalAction;
        }
        if ($this->liveMaterialType !== null) {
            $result['live_material_type'] = $this->liveMaterialType;
        }
        if ($this->localAccountId !== null) {
            $result['local_account_id'] = $this->localAccountId;
        }
        if ($this->localAssetType !== null) {
            $result['local_asset_type'] = $this->localAssetType;
        }
        if ($this->localDeliveryScene !== null) {
            $result['local_delivery_scene'] = $this->localDeliveryScene;
        }
        if ($this->marketPageIds !== null) {
            $result['market_page_ids'] = $this->marketPageIds;
        }
        if ($this->marketingGoal !== null) {
            $result['marketing_goal'] = $this->marketingGoal;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->oneCampaignMode !== null) {
            $result['one_campaign_mode'] = $this->oneCampaignMode;
        }
        if ($this->proceduralMaterial !== null) {
            $result['procedural_material'] = $this->proceduralMaterial;
        }
        if ($this->productId !== null) {
            $result['product_id'] = $this->productId;
        }
        if ($this->projectType !== null) {
            $result['project_type'] = $this->projectType;
        }
        if ($this->promotionCardInfo !== null) {
            $result['promotion_card_info'] = $this->promotionCardInfo;
        }
        if ($this->promotionPoiIds !== null) {
            $result['promotion_poi_ids'] = $this->promotionPoiIds;
        }
        if ($this->scheduleTime !== null) {
            $result['schedule_time'] = $this->scheduleTime;
        }
        if ($this->scheduleType !== null) {
            $result['schedule_type'] = $this->scheduleType;
        }
        if ($this->startTime !== null) {
            $result['start_time'] = $this->startTime;
        }
        if ($this->toolPackId !== null) {
            $result['tool_pack_id'] = $this->toolPackId;
        }
        if ($this->toolSelectionMode !== null) {
            $result['tool_selection_mode'] = $this->toolSelectionMode;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['ad_type'] ?? null) !== null) {
            $obj->adType = (string) $v;
        }
        if (($v = $data['aigc_dynamic_creative_switch'] ?? null) !== null) {
            $obj->aigcDynamicCreativeSwitch = (string) $v;
        }
        if (($v = $data['audience'] ?? null) !== null && is_array($v)) {
            $obj->audience = \Oceanengine\Models\LocalOcProjectCreateV30RequestAudience::fromArray($v);
        }
        if (($v = $data['auto_extend_traffic'] ?? null) !== null) {
            $obj->autoExtendTraffic = (string) $v;
        }
        if (($v = $data['auto_update_pois'] ?? null) !== null) {
            $obj->autoUpdatePois = (string) $v;
        }
        if (($v = $data['aweme_id'] ?? null) !== null) {
            $obj->awemeId = (string) $v;
        }
        if (($v = $data['bid'] ?? null) !== null) {
            $obj->bid = (int) $v;
        }
        if (($v = $data['bid_type'] ?? null) !== null) {
            $obj->bidType = (string) $v;
        }
        if (($v = $data['budget'] ?? null) !== null) {
            $obj->budget = (int) $v;
        }
        if (($v = $data['budget_mode'] ?? null) !== null) {
            $obj->budgetMode = (string) $v;
        }
        if (($v = $data['consult_aweme_uid'] ?? null) !== null) {
            $obj->consultAwemeUid = (string) $v;
        }
        if (($v = $data['daily_delivery_seconds'] ?? null) !== null) {
            $obj->dailyDeliverySeconds = (int) $v;
        }
        if (($v = $data['deep_external_action'] ?? null) !== null) {
            $obj->deepExternalAction = (string) $v;
        }
        if (($v = $data['delivery_goal'] ?? null) !== null) {
            $obj->deliveryGoal = (string) $v;
        }
        if (($v = $data['delivery_poi_mode'] ?? null) !== null) {
            $obj->deliveryPoiMode = (string) $v;
        }
        if (($v = $data['end_time'] ?? null) !== null) {
            $obj->endTime = (string) $v;
        }
        if (($v = $data['external_action'] ?? null) !== null) {
            $obj->externalAction = (string) $v;
        }
        if (($v = $data['live_material_type'] ?? null) !== null) {
            $obj->liveMaterialType = (string) $v;
        }
        if (($v = $data['local_account_id'] ?? null) !== null) {
            $obj->localAccountId = (int) $v;
        }
        if (($v = $data['local_asset_type'] ?? null) !== null && is_array($v)) {
            $obj->localAssetType = $v;
        }
        if (($v = $data['local_delivery_scene'] ?? null) !== null) {
            $obj->localDeliveryScene = (string) $v;
        }
        if (($v = $data['market_page_ids'] ?? null) !== null && is_array($v)) {
            $obj->marketPageIds = $v;
        }
        if (($v = $data['marketing_goal'] ?? null) !== null) {
            $obj->marketingGoal = (string) $v;
        }
        if (($v = $data['name'] ?? null) !== null) {
            $obj->name = (string) $v;
        }
        if (($v = $data['one_campaign_mode'] ?? null) !== null) {
            $obj->oneCampaignMode = (string) $v;
        }
        if (($v = $data['procedural_material'] ?? null) !== null && is_array($v)) {
            $obj->proceduralMaterial = \Oceanengine\Models\LocalOcProjectCreateV30RequestProceduralMaterial::fromArray($v);
        }
        if (($v = $data['product_id'] ?? null) !== null) {
            $obj->productId = (int) $v;
        }
        if (($v = $data['project_type'] ?? null) !== null) {
            $obj->projectType = (string) $v;
        }
        if (($v = $data['promotion_card_info'] ?? null) !== null && is_array($v)) {
            $obj->promotionCardInfo = \Oceanengine\Models\LocalOcProjectCreateV30RequestPromotionCardInfo::fromArray($v);
        }
        if (($v = $data['promotion_poi_ids'] ?? null) !== null && is_array($v)) {
            $obj->promotionPoiIds = $v;
        }
        if (($v = $data['schedule_time'] ?? null) !== null) {
            $obj->scheduleTime = (string) $v;
        }
        if (($v = $data['schedule_type'] ?? null) !== null) {
            $obj->scheduleType = (string) $v;
        }
        if (($v = $data['start_time'] ?? null) !== null) {
            $obj->startTime = (string) $v;
        }
        if (($v = $data['tool_pack_id'] ?? null) !== null) {
            $obj->toolPackId = (int) $v;
        }
        if (($v = $data['tool_selection_mode'] ?? null) !== null) {
            $obj->toolSelectionMode = (string) $v;
        }
        return $obj;
    }
}
