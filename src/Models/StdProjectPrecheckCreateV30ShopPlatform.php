<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ShopPlatform
{
    public const ALIBABA_StdProjectPrecheckCreateV30ShopPlatform = 'ALIBABA';
    public const ALIMAMA_StdProjectPrecheckCreateV30ShopPlatform = 'ALIMAMA';
    public const ALIPAY_StdProjectPrecheckCreateV30ShopPlatform = 'ALIPAY';
    public const EASTBUY_StdProjectPrecheckCreateV30ShopPlatform = 'EASTBUY';
    public const HELIANG_StdProjectPrecheckCreateV30ShopPlatform = 'HELIANG';
    public const ITAORED_StdProjectPrecheckCreateV30ShopPlatform = 'ITAORED';
    public const JD_StdProjectPrecheckCreateV30ShopPlatform = 'JD';
    public const MEITUAN_StdProjectPrecheckCreateV30ShopPlatform = 'MEITUAN';
    public const MIDEA_StdProjectPrecheckCreateV30ShopPlatform = 'MIDEA';
    public const OTHER_StdProjectPrecheckCreateV30ShopPlatform = 'OTHER';
    public const PAQUAPP_StdProjectPrecheckCreateV30ShopPlatform = 'PAQUAPP';
    public const PDD_StdProjectPrecheckCreateV30ShopPlatform = 'PDD';
    public const POIZON_StdProjectPrecheckCreateV30ShopPlatform = 'POIZON';
    public const SUNING_StdProjectPrecheckCreateV30ShopPlatform = 'SUNING';
    public const TB_StdProjectPrecheckCreateV30ShopPlatform = 'TB';
    public const TBELE_StdProjectPrecheckCreateV30ShopPlatform = 'TBELE';
    public const VIP_SHOP_StdProjectPrecheckCreateV30ShopPlatform = 'VIP_SHOP';
    public const YIPINTEMIAN_StdProjectPrecheckCreateV30ShopPlatform = 'YIPINTEMIAN';
    public const ZHENCHU_StdProjectPrecheckCreateV30ShopPlatform = 'ZHENCHU';

    public const ALLOWED_VALUES = [
        self::ALIBABA_StdProjectPrecheckCreateV30ShopPlatform,
        self::ALIMAMA_StdProjectPrecheckCreateV30ShopPlatform,
        self::ALIPAY_StdProjectPrecheckCreateV30ShopPlatform,
        self::EASTBUY_StdProjectPrecheckCreateV30ShopPlatform,
        self::HELIANG_StdProjectPrecheckCreateV30ShopPlatform,
        self::ITAORED_StdProjectPrecheckCreateV30ShopPlatform,
        self::JD_StdProjectPrecheckCreateV30ShopPlatform,
        self::MEITUAN_StdProjectPrecheckCreateV30ShopPlatform,
        self::MIDEA_StdProjectPrecheckCreateV30ShopPlatform,
        self::OTHER_StdProjectPrecheckCreateV30ShopPlatform,
        self::PAQUAPP_StdProjectPrecheckCreateV30ShopPlatform,
        self::PDD_StdProjectPrecheckCreateV30ShopPlatform,
        self::POIZON_StdProjectPrecheckCreateV30ShopPlatform,
        self::SUNING_StdProjectPrecheckCreateV30ShopPlatform,
        self::TB_StdProjectPrecheckCreateV30ShopPlatform,
        self::TBELE_StdProjectPrecheckCreateV30ShopPlatform,
        self::VIP_SHOP_StdProjectPrecheckCreateV30ShopPlatform,
        self::YIPINTEMIAN_StdProjectPrecheckCreateV30ShopPlatform,
        self::ZHENCHU_StdProjectPrecheckCreateV30ShopPlatform,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ShopPlatform', $value));
        }
        return (string) $value;
    }
}
