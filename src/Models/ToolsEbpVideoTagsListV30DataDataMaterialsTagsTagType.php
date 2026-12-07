<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType
{
    public const CUSTOM_ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType = 'CUSTOM';
    public const SYSTEM_ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType = 'SYSTEM';

    public const ALLOWED_VALUES = [
        self::CUSTOM_ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType,
        self::SYSTEM_ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsEbpVideoTagsListV30DataDataMaterialsTagsTagType', $value));
        }
        return (string) $value;
    }
}
