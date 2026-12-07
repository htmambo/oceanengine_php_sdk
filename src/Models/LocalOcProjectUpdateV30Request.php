<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalOcProjectUpdateV30Request implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\LocalOcProjectUpdateV30AigcDynamicCreativeSwitch
     */
    protected ?string $aigcDynamicCreativeSwitch = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience
     */
    protected ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience $audience = null;

    /**
     * 出价（单位：分）
     * @var int
     */
    protected ?int $bid = null;

    /**
     * 预算（单位：分）
     * @var int
     */
    protected ?int $budget = null;

    /**
     * 私信接待抖音号；不传不更新，空字符串删除，非空字符串查询并更新
     * @var string
     */
    protected ?string $consultAwemeUid = null;

    /**
     * 每日投放时长（单位：秒，必须为1800s的整数倍） 仅local_delivery_scene=“EXTERNAL”线索且直播且schedule_type=DAILY_DELIVERY_DURATION时允许传
     * @var int
     */
    protected ?int $dailyDeliverySeconds = null;

    /**
     * 结束投放时间 注意：当schedule_type=“START_TO_END”时支持填写该字段
     * @var string
     */
    protected ?string $endTime = null;

    /**
     * 本地推广告主ID
     * @var int
     */
    protected ?int $localAccountId = null;

    /**
     * 营销页ID列表，最多10个；仅在更新后的落地页包含营销页时传入
     * @var int[]
     */
    protected ?array $marketPageIds = null;

    /**
     * 项目名称，长度是1-50个字（两个英文字符占1个字）
     * @var string
     */
    protected ?string $name = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial
     */
    protected ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial $proceduralMaterial = null;

    /**
     * 待更新项目ID
     * @var int
     */
    protected ?int $projectId = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo
     */
    protected ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo $promotionCardInfo = null;

    /**
     * schedule_time
     * @var string
     */
    protected ?string $scheduleTime = null;

    /**
     * @var \Oceanengine\Models\LocalOcProjectUpdateV30ScheduleType
     */
    protected ?string $scheduleType = null;

    /**
     * @return \Oceanengine\Models\LocalOcProjectUpdateV30AigcDynamicCreativeSwitch
     */
    public function getAigcDynamicCreativeSwitch(): ?string
    {
        return $this->aigcDynamicCreativeSwitch;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectUpdateV30AigcDynamicCreativeSwitch $aigcDynamicCreativeSwitch
     * @return self
     */
    public function setAigcDynamicCreativeSwitch(?string $aigcDynamicCreativeSwitch): self
    {
        $this->aigcDynamicCreativeSwitch = $aigcDynamicCreativeSwitch;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience
     */
    public function getAudience(): ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience
    {
        return $this->audience;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience $audience
     * @return self
     */
    public function setAudience(?\Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience $audience): self
    {
        $this->audience = $audience;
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
     * 私信接待抖音号；不传不更新，空字符串删除，非空字符串查询并更新
     * @return string
     */
    public function getConsultAwemeUid(): ?string
    {
        return $this->consultAwemeUid;
    }

    /**
     * 私信接待抖音号；不传不更新，空字符串删除，非空字符串查询并更新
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
     * 本地推广告主ID
     * @return int
     */
    public function getLocalAccountId(): ?int
    {
        return $this->localAccountId;
    }

    /**
     * 本地推广告主ID
     * @param int $localAccountId
     * @return self
     */
    public function setLocalAccountId(?int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 营销页ID列表，最多10个；仅在更新后的落地页包含营销页时传入
     * @return int[]
     */
    public function getMarketPageIds(): ?array
    {
        return $this->marketPageIds;
    }

    /**
     * 营销页ID列表，最多10个；仅在更新后的落地页包含营销页时传入
     * @param int[] $marketPageIds
     * @return self
     */
    public function setMarketPageIds(?array $marketPageIds): self
    {
        $this->marketPageIds = $marketPageIds;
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
     * @return \Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial
     */
    public function getProceduralMaterial(): ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial
    {
        return $this->proceduralMaterial;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial $proceduralMaterial
     * @return self
     */
    public function setProceduralMaterial(?\Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial $proceduralMaterial): self
    {
        $this->proceduralMaterial = $proceduralMaterial;
        return $this;
    }

    /**
     * 待更新项目ID
     * @return int
     */
    public function getProjectId(): ?int
    {
        return $this->projectId;
    }

    /**
     * 待更新项目ID
     * @param int $projectId
     * @return self
     */
    public function setProjectId(?int $projectId): self
    {
        $this->projectId = $projectId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo
     */
    public function getPromotionCardInfo(): ?\Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo
    {
        return $this->promotionCardInfo;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo $promotionCardInfo
     * @return self
     */
    public function setPromotionCardInfo(?\Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo $promotionCardInfo): self
    {
        $this->promotionCardInfo = $promotionCardInfo;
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
     * @return \Oceanengine\Models\LocalOcProjectUpdateV30ScheduleType
     */
    public function getScheduleType(): ?string
    {
        return $this->scheduleType;
    }

    /**
     * @param \Oceanengine\Models\LocalOcProjectUpdateV30ScheduleType $scheduleType
     * @return self
     */
    public function setScheduleType(?string $scheduleType): self
    {
        $this->scheduleType = $scheduleType;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->aigcDynamicCreativeSwitch !== null) {
            $result['aigc_dynamic_creative_switch'] = $this->aigcDynamicCreativeSwitch;
        }
        if ($this->audience !== null) {
            $result['audience'] = $this->audience;
        }
        if ($this->bid !== null) {
            $result['bid'] = $this->bid;
        }
        if ($this->budget !== null) {
            $result['budget'] = $this->budget;
        }
        if ($this->consultAwemeUid !== null) {
            $result['consult_aweme_uid'] = $this->consultAwemeUid;
        }
        if ($this->dailyDeliverySeconds !== null) {
            $result['daily_delivery_seconds'] = $this->dailyDeliverySeconds;
        }
        if ($this->endTime !== null) {
            $result['end_time'] = $this->endTime;
        }
        if ($this->localAccountId !== null) {
            $result['local_account_id'] = $this->localAccountId;
        }
        if ($this->marketPageIds !== null) {
            $result['market_page_ids'] = $this->marketPageIds;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->proceduralMaterial !== null) {
            $result['procedural_material'] = $this->proceduralMaterial;
        }
        if ($this->projectId !== null) {
            $result['project_id'] = $this->projectId;
        }
        if ($this->promotionCardInfo !== null) {
            $result['promotion_card_info'] = $this->promotionCardInfo;
        }
        if ($this->scheduleTime !== null) {
            $result['schedule_time'] = $this->scheduleTime;
        }
        if ($this->scheduleType !== null) {
            $result['schedule_type'] = $this->scheduleType;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['aigc_dynamic_creative_switch'] ?? null) !== null) {
            $obj->aigcDynamicCreativeSwitch = (string) $v;
        }
        if (($v = $data['audience'] ?? null) !== null && is_array($v)) {
            $obj->audience = \Oceanengine\Models\LocalOcProjectUpdateV30RequestAudience::fromArray($v);
        }
        if (($v = $data['bid'] ?? null) !== null) {
            $obj->bid = (int) $v;
        }
        if (($v = $data['budget'] ?? null) !== null) {
            $obj->budget = (int) $v;
        }
        if (($v = $data['consult_aweme_uid'] ?? null) !== null) {
            $obj->consultAwemeUid = (string) $v;
        }
        if (($v = $data['daily_delivery_seconds'] ?? null) !== null) {
            $obj->dailyDeliverySeconds = (int) $v;
        }
        if (($v = $data['end_time'] ?? null) !== null) {
            $obj->endTime = (string) $v;
        }
        if (($v = $data['local_account_id'] ?? null) !== null) {
            $obj->localAccountId = (int) $v;
        }
        if (($v = $data['market_page_ids'] ?? null) !== null && is_array($v)) {
            $obj->marketPageIds = $v;
        }
        if (($v = $data['name'] ?? null) !== null) {
            $obj->name = (string) $v;
        }
        if (($v = $data['procedural_material'] ?? null) !== null && is_array($v)) {
            $obj->proceduralMaterial = \Oceanengine\Models\LocalOcProjectUpdateV30RequestProceduralMaterial::fromArray($v);
        }
        if (($v = $data['project_id'] ?? null) !== null) {
            $obj->projectId = (int) $v;
        }
        if (($v = $data['promotion_card_info'] ?? null) !== null && is_array($v)) {
            $obj->promotionCardInfo = \Oceanengine\Models\LocalOcProjectUpdateV30RequestPromotionCardInfo::fromArray($v);
        }
        if (($v = $data['schedule_time'] ?? null) !== null) {
            $obj->scheduleTime = (string) $v;
        }
        if (($v = $data['schedule_type'] ?? null) !== null) {
            $obj->scheduleType = (string) $v;
        }
        return $obj;
    }
}
