<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties
{
    public const AD_HIGH_QUALITY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'AD_HIGH_QUALITY_MATERIAL';
    public const AD_LOW_QUALITY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'AD_LOW_QUALITY_MATERIAL';
    public const CARRY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'CARRY_MATERIAL';
    public const EXTREMELY_SIMILAR_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'EXTREMELY_SIMILAR_MATERIAL';
    public const FIRST_PUBLISH_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'FIRST_PUBLISH_MATERIAL';
    public const HIDDEN_WATERMARK_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'HIDDEN_WATERMARK_MATERIAL';
    public const SIMILAR_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties = 'SIMILAR_MATERIAL';

    public const ALLOWED_VALUES = [
        self::AD_HIGH_QUALITY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::AD_LOW_QUALITY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::CARRY_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::EXTREMELY_SIMILAR_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::FIRST_PUBLISH_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::HIDDEN_WATERMARK_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
        self::SIMILAR_MATERIAL_OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum OcProjectMaterialGetV30DataVideoMaterialListMaterialProperties', $value));
        }
        return (string) $value;
    }
}
