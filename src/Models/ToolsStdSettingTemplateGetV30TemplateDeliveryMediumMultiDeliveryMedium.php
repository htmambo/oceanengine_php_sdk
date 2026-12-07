<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium
{
    public const ORANGE_AND_AWEME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium = 'ORANGE_AND_AWEME';

    public const ALLOWED_VALUES = [
        self::ORANGE_AND_AWEME_ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsStdSettingTemplateGetV30TemplateDeliveryMediumMultiDeliveryMedium', $value));
        }
        return (string) $value;
    }
}
