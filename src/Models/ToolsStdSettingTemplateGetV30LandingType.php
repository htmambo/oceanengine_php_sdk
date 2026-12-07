<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsStdSettingTemplateGetV30LandingType
{
    public const APP_ToolsStdSettingTemplateGetV30LandingType = 'APP';
    public const DPA_ToolsStdSettingTemplateGetV30LandingType = 'DPA';
    public const LINK_ToolsStdSettingTemplateGetV30LandingType = 'LINK';
    public const MICRO_GAME_ToolsStdSettingTemplateGetV30LandingType = 'MICRO_GAME';
    public const QUICK_APP_ToolsStdSettingTemplateGetV30LandingType = 'QUICK_APP';
    public const SHOP_ToolsStdSettingTemplateGetV30LandingType = 'SHOP';

    public const ALLOWED_VALUES = [
        self::APP_ToolsStdSettingTemplateGetV30LandingType,
        self::DPA_ToolsStdSettingTemplateGetV30LandingType,
        self::LINK_ToolsStdSettingTemplateGetV30LandingType,
        self::MICRO_GAME_ToolsStdSettingTemplateGetV30LandingType,
        self::QUICK_APP_ToolsStdSettingTemplateGetV30LandingType,
        self::SHOP_ToolsStdSettingTemplateGetV30LandingType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsStdSettingTemplateGetV30LandingType', $value));
        }
        return (string) $value;
    }
}
