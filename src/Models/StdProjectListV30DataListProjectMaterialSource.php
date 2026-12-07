<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectListV30DataListProjectMaterialSource
{
    public const AIGC_DYNAMIC_CREATIVE_StdProjectListV30DataListProjectMaterialSource = 'AIGC_DYNAMIC_CREATIVE';
    public const CUSTOM_MATERIAL_StdProjectListV30DataListProjectMaterialSource = 'CUSTOM_MATERIAL';
    public const LIVE_StdProjectListV30DataListProjectMaterialSource = 'LIVE';
    public const SMART_SELECT_MATERIAL_StdProjectListV30DataListProjectMaterialSource = 'SMART_SELECT_MATERIAL';
    public const STAR_DELIVERY_StdProjectListV30DataListProjectMaterialSource = 'STAR_DELIVERY';

    public const ALLOWED_VALUES = [
        self::AIGC_DYNAMIC_CREATIVE_StdProjectListV30DataListProjectMaterialSource,
        self::CUSTOM_MATERIAL_StdProjectListV30DataListProjectMaterialSource,
        self::LIVE_StdProjectListV30DataListProjectMaterialSource,
        self::SMART_SELECT_MATERIAL_StdProjectListV30DataListProjectMaterialSource,
        self::STAR_DELIVERY_StdProjectListV30DataListProjectMaterialSource,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectListV30DataListProjectMaterialSource', $value));
        }
        return (string) $value;
    }
}
