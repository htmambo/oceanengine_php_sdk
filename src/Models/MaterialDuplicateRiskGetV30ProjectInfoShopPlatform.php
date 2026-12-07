<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoShopPlatform
{
    public const ALIBABA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'ALIBABA';
    public const ALIMAMA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'ALIMAMA';
    public const ALIPAY_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'ALIPAY';
    public const EASTBUY_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'EASTBUY';
    public const HELIANG_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'HELIANG';
    public const ITAORED_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'ITAORED';
    public const JD_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'JD';
    public const MEITUAN_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'MEITUAN';
    public const MIDEA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'MIDEA';
    public const OTHER_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'OTHER';
    public const PAQUAPP_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'PAQUAPP';
    public const PDD_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'PDD';
    public const POIZON_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'POIZON';
    public const SUNING_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'SUNING';
    public const TB_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'TB';
    public const VIP_SHOP_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'VIP_SHOP';
    public const YIPINTEMIAN_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'YIPINTEMIAN';
    public const ZHENCHU_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform = 'ZHENCHU';

    public const ALLOWED_VALUES = [
        self::ALIBABA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::ALIMAMA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::ALIPAY_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::EASTBUY_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::HELIANG_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::ITAORED_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::JD_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::MEITUAN_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::MIDEA_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::OTHER_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::PAQUAPP_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::PDD_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::POIZON_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::SUNING_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::TB_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::VIP_SHOP_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::YIPINTEMIAN_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
        self::ZHENCHU_MaterialDuplicateRiskGetV30ProjectInfoShopPlatform,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoShopPlatform', $value));
        }
        return (string) $value;
    }
}
