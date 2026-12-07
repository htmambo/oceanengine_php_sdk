<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialDuplicateRiskGetV30ProjectInfo implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAdType
     */
    protected ?string $adType = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType
     */
    protected ?string $appPromotionType = null;

    /**
     * 对外抖音号 ID，投放身份为 AWEME 时必填。
     * @var string
     */
    protected ?string $awemeId = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoBidType
     */
    protected ?string $bidType = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepBidType
     */
    protected ?string $deepBidType = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepExternalAction
     */
    protected ?string $deepExternalAction = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium
     */
    protected ?string $deliveryMedium = null;

    /**
     * 应用下载或应用调起场景必填的下载链接。
     * @var string
     */
    protected ?string $downloadUrl = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoExternalAction
     */
    protected ?string $externalAction = null;

    /**
     * 关键行为 ID，优化目标为关键行为时支持设置。
     * @var string
     */
    protected ?string $gameAddictionId = null;

    /**
     * 微信或字节小程序、小游戏的资产 ID；对应场景必填。
     * @var int
     */
    protected ?int $instanceId = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoLandingType
     */
    protected ?string $landingType = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMarketingGoal
     */
    protected ?string $marketingGoal = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMultiDeliveryMedium
     */
    protected ?string $multiDeliveryMedium = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoNativeType
     */
    protected ?string $nativeType = null;

    /**
     * 单商品 ID。单商品场景与 product_platform_id 一起必填；商品目录（DPA）场景无需传入。
     * @var int
     */
    protected ?int $productId = null;

    /**
     * 商品库 ID。商品目录（DPA）场景必填，只需此字段；单商品场景与 product_id 一起传入。
     * @var int
     */
    protected ?int $productPlatformId = null;

    /**
     * 快应用资产 ID；快应用场景必填。
     * @var int
     */
    protected ?int $quickAppId = null;

    /**
     * @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoShopPlatform
     */
    protected ?string $shopPlatform = null;

    /**
     * 应用预约下载场景必填的预约链接。
     * @var string
     */
    protected ?string $subscribeUrl = null;

    /**
     * 升级版单商品 ID。单商品场景须同时提供 product_platform_id 和 product_id；商品目录（DPA）场景不使用。
     * @var int
     */
    protected ?int $uniqueProductId = null;

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAdType
     */
    public function getAdType(): ?string
    {
        return $this->adType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAdType $adType
     * @return self
     */
    public function setAdType(?string $adType): self
    {
        $this->adType = $adType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType
     */
    public function getAppPromotionType(): ?string
    {
        return $this->appPromotionType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType $appPromotionType
     * @return self
     */
    public function setAppPromotionType(?string $appPromotionType): self
    {
        $this->appPromotionType = $appPromotionType;
        return $this;
    }

    /**
     * 对外抖音号 ID，投放身份为 AWEME 时必填。
     * @return string
     */
    public function getAwemeId(): ?string
    {
        return $this->awemeId;
    }

    /**
     * 对外抖音号 ID，投放身份为 AWEME 时必填。
     * @param string $awemeId
     * @return self
     */
    public function setAwemeId(?string $awemeId): self
    {
        $this->awemeId = $awemeId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoBidType
     */
    public function getBidType(): ?string
    {
        return $this->bidType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoBidType $bidType
     * @return self
     */
    public function setBidType(?string $bidType): self
    {
        $this->bidType = $bidType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepBidType
     */
    public function getDeepBidType(): ?string
    {
        return $this->deepBidType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepBidType $deepBidType
     * @return self
     */
    public function setDeepBidType(?string $deepBidType): self
    {
        $this->deepBidType = $deepBidType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepExternalAction
     */
    public function getDeepExternalAction(): ?string
    {
        return $this->deepExternalAction;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeepExternalAction $deepExternalAction
     * @return self
     */
    public function setDeepExternalAction(?string $deepExternalAction): self
    {
        $this->deepExternalAction = $deepExternalAction;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium
     */
    public function getDeliveryMedium(): ?string
    {
        return $this->deliveryMedium;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium $deliveryMedium
     * @return self
     */
    public function setDeliveryMedium(?string $deliveryMedium): self
    {
        $this->deliveryMedium = $deliveryMedium;
        return $this;
    }

    /**
     * 应用下载或应用调起场景必填的下载链接。
     * @return string
     */
    public function getDownloadUrl(): ?string
    {
        return $this->downloadUrl;
    }

    /**
     * 应用下载或应用调起场景必填的下载链接。
     * @param string $downloadUrl
     * @return self
     */
    public function setDownloadUrl(?string $downloadUrl): self
    {
        $this->downloadUrl = $downloadUrl;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoExternalAction
     */
    public function getExternalAction(): ?string
    {
        return $this->externalAction;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoExternalAction $externalAction
     * @return self
     */
    public function setExternalAction(?string $externalAction): self
    {
        $this->externalAction = $externalAction;
        return $this;
    }

    /**
     * 关键行为 ID，优化目标为关键行为时支持设置。
     * @return string
     */
    public function getGameAddictionId(): ?string
    {
        return $this->gameAddictionId;
    }

    /**
     * 关键行为 ID，优化目标为关键行为时支持设置。
     * @param string $gameAddictionId
     * @return self
     */
    public function setGameAddictionId(?string $gameAddictionId): self
    {
        $this->gameAddictionId = $gameAddictionId;
        return $this;
    }

    /**
     * 微信或字节小程序、小游戏的资产 ID；对应场景必填。
     * @return int
     */
    public function getInstanceId(): ?int
    {
        return $this->instanceId;
    }

    /**
     * 微信或字节小程序、小游戏的资产 ID；对应场景必填。
     * @param int $instanceId
     * @return self
     */
    public function setInstanceId(?int $instanceId): self
    {
        $this->instanceId = $instanceId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoLandingType
     */
    public function getLandingType(): ?string
    {
        return $this->landingType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoLandingType $landingType
     * @return self
     */
    public function setLandingType(?string $landingType): self
    {
        $this->landingType = $landingType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMarketingGoal
     */
    public function getMarketingGoal(): ?string
    {
        return $this->marketingGoal;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMarketingGoal $marketingGoal
     * @return self
     */
    public function setMarketingGoal(?string $marketingGoal): self
    {
        $this->marketingGoal = $marketingGoal;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMultiDeliveryMedium
     */
    public function getMultiDeliveryMedium(): ?string
    {
        return $this->multiDeliveryMedium;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoMultiDeliveryMedium $multiDeliveryMedium
     * @return self
     */
    public function setMultiDeliveryMedium(?string $multiDeliveryMedium): self
    {
        $this->multiDeliveryMedium = $multiDeliveryMedium;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoNativeType
     */
    public function getNativeType(): ?string
    {
        return $this->nativeType;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoNativeType $nativeType
     * @return self
     */
    public function setNativeType(?string $nativeType): self
    {
        $this->nativeType = $nativeType;
        return $this;
    }

    /**
     * 单商品 ID。单商品场景与 product_platform_id 一起必填；商品目录（DPA）场景无需传入。
     * @return int
     */
    public function getProductId(): ?int
    {
        return $this->productId;
    }

    /**
     * 单商品 ID。单商品场景与 product_platform_id 一起必填；商品目录（DPA）场景无需传入。
     * @param int $productId
     * @return self
     */
    public function setProductId(?int $productId): self
    {
        $this->productId = $productId;
        return $this;
    }

    /**
     * 商品库 ID。商品目录（DPA）场景必填，只需此字段；单商品场景与 product_id 一起传入。
     * @return int
     */
    public function getProductPlatformId(): ?int
    {
        return $this->productPlatformId;
    }

    /**
     * 商品库 ID。商品目录（DPA）场景必填，只需此字段；单商品场景与 product_id 一起传入。
     * @param int $productPlatformId
     * @return self
     */
    public function setProductPlatformId(?int $productPlatformId): self
    {
        $this->productPlatformId = $productPlatformId;
        return $this;
    }

    /**
     * 快应用资产 ID；快应用场景必填。
     * @return int
     */
    public function getQuickAppId(): ?int
    {
        return $this->quickAppId;
    }

    /**
     * 快应用资产 ID；快应用场景必填。
     * @param int $quickAppId
     * @return self
     */
    public function setQuickAppId(?int $quickAppId): self
    {
        $this->quickAppId = $quickAppId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoShopPlatform
     */
    public function getShopPlatform(): ?string
    {
        return $this->shopPlatform;
    }

    /**
     * @param \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfoShopPlatform $shopPlatform
     * @return self
     */
    public function setShopPlatform(?string $shopPlatform): self
    {
        $this->shopPlatform = $shopPlatform;
        return $this;
    }

    /**
     * 应用预约下载场景必填的预约链接。
     * @return string
     */
    public function getSubscribeUrl(): ?string
    {
        return $this->subscribeUrl;
    }

    /**
     * 应用预约下载场景必填的预约链接。
     * @param string $subscribeUrl
     * @return self
     */
    public function setSubscribeUrl(?string $subscribeUrl): self
    {
        $this->subscribeUrl = $subscribeUrl;
        return $this;
    }

    /**
     * 升级版单商品 ID。单商品场景须同时提供 product_platform_id 和 product_id；商品目录（DPA）场景不使用。
     * @return int
     */
    public function getUniqueProductId(): ?int
    {
        return $this->uniqueProductId;
    }

    /**
     * 升级版单商品 ID。单商品场景须同时提供 product_platform_id 和 product_id；商品目录（DPA）场景不使用。
     * @param int $uniqueProductId
     * @return self
     */
    public function setUniqueProductId(?int $uniqueProductId): self
    {
        $this->uniqueProductId = $uniqueProductId;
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
        if ($this->appPromotionType !== null) {
            $result['app_promotion_type'] = $this->appPromotionType;
        }
        if ($this->awemeId !== null) {
            $result['aweme_id'] = $this->awemeId;
        }
        if ($this->bidType !== null) {
            $result['bid_type'] = $this->bidType;
        }
        if ($this->deepBidType !== null) {
            $result['deep_bid_type'] = $this->deepBidType;
        }
        if ($this->deepExternalAction !== null) {
            $result['deep_external_action'] = $this->deepExternalAction;
        }
        if ($this->deliveryMedium !== null) {
            $result['delivery_medium'] = $this->deliveryMedium;
        }
        if ($this->downloadUrl !== null) {
            $result['download_url'] = $this->downloadUrl;
        }
        if ($this->externalAction !== null) {
            $result['external_action'] = $this->externalAction;
        }
        if ($this->gameAddictionId !== null) {
            $result['game_addiction_id'] = $this->gameAddictionId;
        }
        if ($this->instanceId !== null) {
            $result['instance_id'] = $this->instanceId;
        }
        if ($this->landingType !== null) {
            $result['landing_type'] = $this->landingType;
        }
        if ($this->marketingGoal !== null) {
            $result['marketing_goal'] = $this->marketingGoal;
        }
        if ($this->multiDeliveryMedium !== null) {
            $result['multi_delivery_medium'] = $this->multiDeliveryMedium;
        }
        if ($this->nativeType !== null) {
            $result['native_type'] = $this->nativeType;
        }
        if ($this->productId !== null) {
            $result['product_id'] = $this->productId;
        }
        if ($this->productPlatformId !== null) {
            $result['product_platform_id'] = $this->productPlatformId;
        }
        if ($this->quickAppId !== null) {
            $result['quick_app_id'] = $this->quickAppId;
        }
        if ($this->shopPlatform !== null) {
            $result['shop_platform'] = $this->shopPlatform;
        }
        if ($this->subscribeUrl !== null) {
            $result['subscribe_url'] = $this->subscribeUrl;
        }
        if ($this->uniqueProductId !== null) {
            $result['unique_product_id'] = $this->uniqueProductId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['ad_type'] ?? null) !== null) {
            $obj->adType = (string) $v;
        }
        if (($v = $data['app_promotion_type'] ?? null) !== null) {
            $obj->appPromotionType = (string) $v;
        }
        if (($v = $data['aweme_id'] ?? null) !== null) {
            $obj->awemeId = (string) $v;
        }
        if (($v = $data['bid_type'] ?? null) !== null) {
            $obj->bidType = (string) $v;
        }
        if (($v = $data['deep_bid_type'] ?? null) !== null) {
            $obj->deepBidType = (string) $v;
        }
        if (($v = $data['deep_external_action'] ?? null) !== null) {
            $obj->deepExternalAction = (string) $v;
        }
        if (($v = $data['delivery_medium'] ?? null) !== null) {
            $obj->deliveryMedium = (string) $v;
        }
        if (($v = $data['download_url'] ?? null) !== null) {
            $obj->downloadUrl = (string) $v;
        }
        if (($v = $data['external_action'] ?? null) !== null) {
            $obj->externalAction = (string) $v;
        }
        if (($v = $data['game_addiction_id'] ?? null) !== null) {
            $obj->gameAddictionId = (string) $v;
        }
        if (($v = $data['instance_id'] ?? null) !== null) {
            $obj->instanceId = (int) $v;
        }
        if (($v = $data['landing_type'] ?? null) !== null) {
            $obj->landingType = (string) $v;
        }
        if (($v = $data['marketing_goal'] ?? null) !== null) {
            $obj->marketingGoal = (string) $v;
        }
        if (($v = $data['multi_delivery_medium'] ?? null) !== null) {
            $obj->multiDeliveryMedium = (string) $v;
        }
        if (($v = $data['native_type'] ?? null) !== null) {
            $obj->nativeType = (string) $v;
        }
        if (($v = $data['product_id'] ?? null) !== null) {
            $obj->productId = (int) $v;
        }
        if (($v = $data['product_platform_id'] ?? null) !== null) {
            $obj->productPlatformId = (int) $v;
        }
        if (($v = $data['quick_app_id'] ?? null) !== null) {
            $obj->quickAppId = (int) $v;
        }
        if (($v = $data['shop_platform'] ?? null) !== null) {
            $obj->shopPlatform = (string) $v;
        }
        if (($v = $data['subscribe_url'] ?? null) !== null) {
            $obj->subscribeUrl = (string) $v;
        }
        if (($v = $data['unique_product_id'] ?? null) !== null) {
            $obj->uniqueProductId = (int) $v;
        }
        return $obj;
    }
}
