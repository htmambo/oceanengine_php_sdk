<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsStdSettingTemplateGetV30AdType
{
    public const ALL_ToolsStdSettingTemplateGetV30AdType = 'ALL';
    public const SEARCH_ToolsStdSettingTemplateGetV30AdType = 'SEARCH';

    public const ALLOWED_VALUES = [
        self::ALL_ToolsStdSettingTemplateGetV30AdType,
        self::SEARCH_ToolsStdSettingTemplateGetV30AdType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsStdSettingTemplateGetV30AdType', $value));
        }
        return (string) $value;
    }
}
