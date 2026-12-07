<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectListV30FilteringProjectMaterialSource
{
    public const AIGC_DYNAMIC_CREATIVE_StdProjectListV30FilteringProjectMaterialSource = 'AIGC_DYNAMIC_CREATIVE';
    public const CUSTOM_MATERIAL_StdProjectListV30FilteringProjectMaterialSource = 'CUSTOM_MATERIAL';
    public const STAR_DELIVERY_StdProjectListV30FilteringProjectMaterialSource = 'STAR_DELIVERY';

    public const ALLOWED_VALUES = [
        self::AIGC_DYNAMIC_CREATIVE_StdProjectListV30FilteringProjectMaterialSource,
        self::CUSTOM_MATERIAL_StdProjectListV30FilteringProjectMaterialSource,
        self::STAR_DELIVERY_StdProjectListV30FilteringProjectMaterialSource,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectListV30FilteringProjectMaterialSource', $value));
        }
        return (string) $value;
    }
}
