<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType
{
    public const APP_GAME_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'APP_GAME';
    public const APP_INTERNET_SERVICE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'APP_INTERNET_SERVICE';
    public const APP_SHOP_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'APP_SHOP';
    public const INSURANCE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'INSURANCE';
    public const MICRO_APP_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'MICRO_APP';
    public const MICRO_GAME_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'MICRO_GAME';
    public const ONLINE_SUBSCRIBE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'ONLINE_SUBSCRIBE';
    public const PRIVATE_CHAT_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'PRIVATE_CHAT';
    public const SHOPPING_CART_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType = 'SHOPPING_CART';

    public const ALLOWED_VALUES = [
        self::APP_GAME_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::APP_INTERNET_SERVICE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::APP_SHOP_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::INSURANCE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::MICRO_APP_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::MICRO_GAME_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::ONLINE_SUBSCRIBE_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::PRIVATE_CHAT_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
        self::SHOPPING_CART_StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsAnchorMaterialListAnchorType', $value));
        }
        return (string) $value;
    }
}
