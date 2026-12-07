<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode
{
    public const CREATIVE_IMAGE_MODE_LARGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode = 'CREATIVE_IMAGE_MODE_LARGE';
    public const CREATIVE_IMAGE_MODE_LARGE_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode = 'CREATIVE_IMAGE_MODE_LARGE_VERTICAL';
    public const CREATIVE_IMAGE_MODE_SMALL_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode = 'CREATIVE_IMAGE_MODE_SMALL';
    public const SEARCH_AD_SMALL_IMAGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode = 'SEARCH_AD_SMALL_IMAGE';
    public const TOUTIAO_SEARCH_AD_IMAGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode = 'TOUTIAO_SEARCH_AD_IMAGE';

    public const ALLOWED_VALUES = [
        self::CREATIVE_IMAGE_MODE_LARGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode,
        self::CREATIVE_IMAGE_MODE_LARGE_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode,
        self::CREATIVE_IMAGE_MODE_SMALL_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode,
        self::SEARCH_AD_SMALL_IMAGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode,
        self::TOUTIAO_SEARCH_AD_IMAGE_StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsImageMaterialListImageMode', $value));
        }
        return (string) $value;
    }
}
