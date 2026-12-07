<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class OcProjectToolsAudienceCreateV30RequestDeliverySetting implements \JsonSerializable
{
    /**
     * 调控转化出价
     * @var float
     */
    protected ?float $cpaBid = null;

    /**
     * 表达愿意提升xx%的出价
     * @var float
     */
    protected ?float $cpaBidRate = null;

    /**
     * 调控深度转化出价
     * @var float
     */
    protected ?float $deepBid = null;

    /**
     * 表达愿意提升xx%的深度转化出价
     * @var float
     */
    protected ?float $deepBidRate = null;

    /**
     * 调控首日ROI目标
     * @var float
     */
    protected ?float $firstRoiGoal = null;

    /**
     * 首日ROI目标调整比例
     * @var float
     */
    protected ?float $firstRoiGoalRate = null;

    /**
     * 调控ROI目标
     * @var float
     */
    protected ?float $roiGoal = null;

    /**
     * 愿意降低xx%的ROI系数目标
     * @var float
     */
    protected ?float $roiGoalRate = null;

    /**
     * @var \Oceanengine\Models\OcProjectToolsAudienceCreateV30DeliverySettingSettingType
     */
    protected ?string $settingType = null;

    /**
     * 调控7日ROI目标
     * @var float
     */
    protected ?float $sevenRoiGoal = null;

    /**
     * 7日ROI目标调整比例
     * @var float
     */
    protected ?float $sevenRoiGoalRate = null;

    /**
     * 调控转化出价
     * @return float
     */
    public function getCpaBid(): ?float
    {
        return $this->cpaBid;
    }

    /**
     * 调控转化出价
     * @param float $cpaBid
     * @return self
     */
    public function setCpaBid(?float $cpaBid): self
    {
        $this->cpaBid = $cpaBid;
        return $this;
    }

    /**
     * 表达愿意提升xx%的出价
     * @return float
     */
    public function getCpaBidRate(): ?float
    {
        return $this->cpaBidRate;
    }

    /**
     * 表达愿意提升xx%的出价
     * @param float $cpaBidRate
     * @return self
     */
    public function setCpaBidRate(?float $cpaBidRate): self
    {
        $this->cpaBidRate = $cpaBidRate;
        return $this;
    }

    /**
     * 调控深度转化出价
     * @return float
     */
    public function getDeepBid(): ?float
    {
        return $this->deepBid;
    }

    /**
     * 调控深度转化出价
     * @param float $deepBid
     * @return self
     */
    public function setDeepBid(?float $deepBid): self
    {
        $this->deepBid = $deepBid;
        return $this;
    }

    /**
     * 表达愿意提升xx%的深度转化出价
     * @return float
     */
    public function getDeepBidRate(): ?float
    {
        return $this->deepBidRate;
    }

    /**
     * 表达愿意提升xx%的深度转化出价
     * @param float $deepBidRate
     * @return self
     */
    public function setDeepBidRate(?float $deepBidRate): self
    {
        $this->deepBidRate = $deepBidRate;
        return $this;
    }

    /**
     * 调控首日ROI目标
     * @return float
     */
    public function getFirstRoiGoal(): ?float
    {
        return $this->firstRoiGoal;
    }

    /**
     * 调控首日ROI目标
     * @param float $firstRoiGoal
     * @return self
     */
    public function setFirstRoiGoal(?float $firstRoiGoal): self
    {
        $this->firstRoiGoal = $firstRoiGoal;
        return $this;
    }

    /**
     * 首日ROI目标调整比例
     * @return float
     */
    public function getFirstRoiGoalRate(): ?float
    {
        return $this->firstRoiGoalRate;
    }

    /**
     * 首日ROI目标调整比例
     * @param float $firstRoiGoalRate
     * @return self
     */
    public function setFirstRoiGoalRate(?float $firstRoiGoalRate): self
    {
        $this->firstRoiGoalRate = $firstRoiGoalRate;
        return $this;
    }

    /**
     * 调控ROI目标
     * @return float
     */
    public function getRoiGoal(): ?float
    {
        return $this->roiGoal;
    }

    /**
     * 调控ROI目标
     * @param float $roiGoal
     * @return self
     */
    public function setRoiGoal(?float $roiGoal): self
    {
        $this->roiGoal = $roiGoal;
        return $this;
    }

    /**
     * 愿意降低xx%的ROI系数目标
     * @return float
     */
    public function getRoiGoalRate(): ?float
    {
        return $this->roiGoalRate;
    }

    /**
     * 愿意降低xx%的ROI系数目标
     * @param float $roiGoalRate
     * @return self
     */
    public function setRoiGoalRate(?float $roiGoalRate): self
    {
        $this->roiGoalRate = $roiGoalRate;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\OcProjectToolsAudienceCreateV30DeliverySettingSettingType
     */
    public function getSettingType(): ?string
    {
        return $this->settingType;
    }

    /**
     * @param \Oceanengine\Models\OcProjectToolsAudienceCreateV30DeliverySettingSettingType $settingType
     * @return self
     */
    public function setSettingType(?string $settingType): self
    {
        $this->settingType = $settingType;
        return $this;
    }

    /**
     * 调控7日ROI目标
     * @return float
     */
    public function getSevenRoiGoal(): ?float
    {
        return $this->sevenRoiGoal;
    }

    /**
     * 调控7日ROI目标
     * @param float $sevenRoiGoal
     * @return self
     */
    public function setSevenRoiGoal(?float $sevenRoiGoal): self
    {
        $this->sevenRoiGoal = $sevenRoiGoal;
        return $this;
    }

    /**
     * 7日ROI目标调整比例
     * @return float
     */
    public function getSevenRoiGoalRate(): ?float
    {
        return $this->sevenRoiGoalRate;
    }

    /**
     * 7日ROI目标调整比例
     * @param float $sevenRoiGoalRate
     * @return self
     */
    public function setSevenRoiGoalRate(?float $sevenRoiGoalRate): self
    {
        $this->sevenRoiGoalRate = $sevenRoiGoalRate;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->cpaBid !== null) {
            $result['cpa_bid'] = $this->cpaBid;
        }
        if ($this->cpaBidRate !== null) {
            $result['cpa_bid_rate'] = $this->cpaBidRate;
        }
        if ($this->deepBid !== null) {
            $result['deep_bid'] = $this->deepBid;
        }
        if ($this->deepBidRate !== null) {
            $result['deep_bid_rate'] = $this->deepBidRate;
        }
        if ($this->firstRoiGoal !== null) {
            $result['first_roi_goal'] = $this->firstRoiGoal;
        }
        if ($this->firstRoiGoalRate !== null) {
            $result['first_roi_goal_rate'] = $this->firstRoiGoalRate;
        }
        if ($this->roiGoal !== null) {
            $result['roi_goal'] = $this->roiGoal;
        }
        if ($this->roiGoalRate !== null) {
            $result['roi_goal_rate'] = $this->roiGoalRate;
        }
        if ($this->settingType !== null) {
            $result['setting_type'] = $this->settingType;
        }
        if ($this->sevenRoiGoal !== null) {
            $result['seven_roi_goal'] = $this->sevenRoiGoal;
        }
        if ($this->sevenRoiGoalRate !== null) {
            $result['seven_roi_goal_rate'] = $this->sevenRoiGoalRate;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['cpa_bid'] ?? null) !== null) {
            $obj->cpaBid = (float) $v;
        }
        if (($v = $data['cpa_bid_rate'] ?? null) !== null) {
            $obj->cpaBidRate = (float) $v;
        }
        if (($v = $data['deep_bid'] ?? null) !== null) {
            $obj->deepBid = (float) $v;
        }
        if (($v = $data['deep_bid_rate'] ?? null) !== null) {
            $obj->deepBidRate = (float) $v;
        }
        if (($v = $data['first_roi_goal'] ?? null) !== null) {
            $obj->firstRoiGoal = (float) $v;
        }
        if (($v = $data['first_roi_goal_rate'] ?? null) !== null) {
            $obj->firstRoiGoalRate = (float) $v;
        }
        if (($v = $data['roi_goal'] ?? null) !== null) {
            $obj->roiGoal = (float) $v;
        }
        if (($v = $data['roi_goal_rate'] ?? null) !== null) {
            $obj->roiGoalRate = (float) $v;
        }
        if (($v = $data['setting_type'] ?? null) !== null) {
            $obj->settingType = (string) $v;
        }
        if (($v = $data['seven_roi_goal'] ?? null) !== null) {
            $obj->sevenRoiGoal = (float) $v;
        }
        if (($v = $data['seven_roi_goal_rate'] ?? null) !== null) {
            $obj->sevenRoiGoalRate = (float) $v;
        }
        return $obj;
    }
}
