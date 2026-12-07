<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode
{
    public const IMAGE_MODE_VIDEO_LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode = 'IMAGE_MODE_VIDEO';
    public const IMAGE_MODE_VIDEO_VERTICAL_LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode = 'IMAGE_MODE_VIDEO_VERTICAL';

    public const ALLOWED_VALUES = [
        self::IMAGE_MODE_VIDEO_LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode,
        self::IMAGE_MODE_VIDEO_VERTICAL_LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30ProceduralMaterialVideoMaterialListImageMode', $value));
        }
        return (string) $value;
    }
}
