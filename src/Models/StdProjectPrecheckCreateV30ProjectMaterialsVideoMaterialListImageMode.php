<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode
{
    public const CREATIVE_IMAGE_MODE_VIDEO_StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode = 'CREATIVE_IMAGE_MODE_VIDEO';
    public const CREATIVE_IMAGE_MODE_VIDEO_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode = 'CREATIVE_IMAGE_MODE_VIDEO_VERTICAL';

    public const ALLOWED_VALUES = [
        self::CREATIVE_IMAGE_MODE_VIDEO_StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode,
        self::CREATIVE_IMAGE_MODE_VIDEO_VERTICAL_StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsVideoMaterialListImageMode', $value));
        }
        return (string) $value;
    }
}
