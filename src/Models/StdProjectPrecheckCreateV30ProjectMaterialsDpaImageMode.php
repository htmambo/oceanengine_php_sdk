<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode
{
    public const CREATIVE_IMAGE_MODE_LARGE_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode = 'CREATIVE_IMAGE_MODE_LARGE';
    public const CREATIVE_IMAGE_MODE_SMALL_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode = 'CREATIVE_IMAGE_MODE_SMALL';
    public const CREATIVE_IMAGE_MODE_UNION_SPLASH_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode = 'CREATIVE_IMAGE_MODE_UNION_SPLASH';
    public const CREATIVE_IMAGE_MODE_VIDEO_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode = 'CREATIVE_IMAGE_MODE_VIDEO';
    public const CREATIVE_IMAGE_MODE_VIDEO_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode = 'CREATIVE_IMAGE_MODE_VIDEO_VERTICAL';

    public const ALLOWED_VALUES = [
        self::CREATIVE_IMAGE_MODE_LARGE_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode,
        self::CREATIVE_IMAGE_MODE_SMALL_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode,
        self::CREATIVE_IMAGE_MODE_UNION_SPLASH_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode,
        self::CREATIVE_IMAGE_MODE_VIDEO_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode,
        self::CREATIVE_IMAGE_MODE_VIDEO_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsDpaImageMode', $value));
        }
        return (string) $value;
    }
}
