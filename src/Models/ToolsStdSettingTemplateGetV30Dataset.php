<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsStdSettingTemplateGetV30Dataset
{
    public const BASE_ToolsStdSettingTemplateGetV30Dataset = 'BASE';
    public const FULL_ToolsStdSettingTemplateGetV30Dataset = 'FULL';

    public const ALLOWED_VALUES = [
        self::BASE_ToolsStdSettingTemplateGetV30Dataset,
        self::FULL_ToolsStdSettingTemplateGetV30Dataset,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsStdSettingTemplateGetV30Dataset', $value));
        }
        return (string) $value;
    }
}
