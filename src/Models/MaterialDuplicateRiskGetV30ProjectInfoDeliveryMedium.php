<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium
{
    public const APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'APP';
    public const AWEME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'AWEME';
    public const BYTE_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'BYTE_APP';
    public const BYTE_GAME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'BYTE_GAME';
    public const ENTERPRISE_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'ENTERPRISE';
    public const ORANGE_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'ORANGE';
    public const QUICK_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'QUICK_APP';
    public const THIRDPARTY_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'THIRDPARTY';
    public const WECHAT_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'WECHAT_APP';
    public const WECHAT_GAME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium = 'WECHAT_GAME';

    public const ALLOWED_VALUES = [
        self::APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::AWEME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::BYTE_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::BYTE_GAME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::ENTERPRISE_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::ORANGE_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::QUICK_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::THIRDPARTY_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::WECHAT_APP_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
        self::WECHAT_GAME_MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoDeliveryMedium', $value));
        }
        return (string) $value;
    }
}
