<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium
{
    public const APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'APP';
    public const AWEME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'AWEME';
    public const BYTE_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'BYTE_APP';
    public const BYTE_GAME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'BYTE_GAME';
    public const ENTERPRISE_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'ENTERPRISE';
    public const ORANGE_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'ORANGE';
    public const QUICK_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'QUICK_APP';
    public const THIRDPARTY_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'THIRDPARTY';
    public const WECHAT_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'WECHAT_APP';
    public const WECHAT_GAME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium = 'WECHAT_GAME';

    public const ALLOWED_VALUES = [
        self::APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::AWEME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::BYTE_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::BYTE_GAME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::ENTERPRISE_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::ORANGE_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::QUICK_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::THIRDPARTY_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::WECHAT_APP_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
        self::WECHAT_GAME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsStdSettingTemplateGetV30TemplateDeliveryMediumDeliveryMedium', $value));
        }
        return (string) $value;
    }
}
