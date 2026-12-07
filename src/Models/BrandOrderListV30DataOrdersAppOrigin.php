<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class BrandOrderListV30DataOrdersAppOrigin
{
    public const AWEME_BrandOrderListV30DataOrdersAppOrigin = 'AWEME';
    public const AWEME_JINGXUAN_BrandOrderListV30DataOrdersAppOrigin = 'AWEME_JINGXUAN';
    public const CROSS_APPS_BrandOrderListV30DataOrdersAppOrigin = 'CrossApps';
    public const NOVEL_BrandOrderListV30DataOrdersAppOrigin = 'Novel';
    public const SHORT_DRAMA_BrandOrderListV30DataOrdersAppOrigin = 'ShortDrama';
    public const TOUTIAO_BrandOrderListV30DataOrdersAppOrigin = 'TOUTIAO';
    public const XIGUA_BrandOrderListV30DataOrdersAppOrigin = 'XIGUA';

    public const ALLOWED_VALUES = [
        self::AWEME_BrandOrderListV30DataOrdersAppOrigin,
        self::AWEME_JINGXUAN_BrandOrderListV30DataOrdersAppOrigin,
        self::CROSS_APPS_BrandOrderListV30DataOrdersAppOrigin,
        self::NOVEL_BrandOrderListV30DataOrdersAppOrigin,
        self::SHORT_DRAMA_BrandOrderListV30DataOrdersAppOrigin,
        self::TOUTIAO_BrandOrderListV30DataOrdersAppOrigin,
        self::XIGUA_BrandOrderListV30DataOrdersAppOrigin,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum BrandOrderListV30DataOrdersAppOrigin', $value));
        }
        return (string) $value;
    }
}
