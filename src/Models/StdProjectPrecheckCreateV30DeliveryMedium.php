<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30DeliveryMedium
{
    public const APP_StdProjectPrecheckCreateV30DeliveryMedium = 'APP';
    public const AWEME_StdProjectPrecheckCreateV30DeliveryMedium = 'AWEME';
    public const BYTE_APP_StdProjectPrecheckCreateV30DeliveryMedium = 'BYTE_APP';
    public const BYTE_GAME_StdProjectPrecheckCreateV30DeliveryMedium = 'BYTE_GAME';
    public const ENTERPRISE_StdProjectPrecheckCreateV30DeliveryMedium = 'ENTERPRISE';
    public const ORANGE_StdProjectPrecheckCreateV30DeliveryMedium = 'ORANGE';
    public const QUICK_APP_StdProjectPrecheckCreateV30DeliveryMedium = 'QUICK_APP';
    public const THIRDPARTY_StdProjectPrecheckCreateV30DeliveryMedium = 'THIRDPARTY';
    public const WECHAT_APP_StdProjectPrecheckCreateV30DeliveryMedium = 'WECHAT_APP';
    public const WECHAT_GAME_StdProjectPrecheckCreateV30DeliveryMedium = 'WECHAT_GAME';

    public const ALLOWED_VALUES = [
        self::APP_StdProjectPrecheckCreateV30DeliveryMedium,
        self::AWEME_StdProjectPrecheckCreateV30DeliveryMedium,
        self::BYTE_APP_StdProjectPrecheckCreateV30DeliveryMedium,
        self::BYTE_GAME_StdProjectPrecheckCreateV30DeliveryMedium,
        self::ENTERPRISE_StdProjectPrecheckCreateV30DeliveryMedium,
        self::ORANGE_StdProjectPrecheckCreateV30DeliveryMedium,
        self::QUICK_APP_StdProjectPrecheckCreateV30DeliveryMedium,
        self::THIRDPARTY_StdProjectPrecheckCreateV30DeliveryMedium,
        self::WECHAT_APP_StdProjectPrecheckCreateV30DeliveryMedium,
        self::WECHAT_GAME_StdProjectPrecheckCreateV30DeliveryMedium,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30DeliveryMedium', $value));
        }
        return (string) $value;
    }
}
