<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType
{
    public const CUSTOM_ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType = 'CUSTOM';
    public const SYSTEM_ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType = 'SYSTEM';

    public const ALLOWED_VALUES = [
        self::CUSTOM_ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType,
        self::SYSTEM_ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsEbpVideoTagsUpdateV30DataDataResultsTagsTagType', $value));
        }
        return (string) $value;
    }
}
