<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsEbpVideoTagsUpdateV30SystemTagNames
{
    public const GAME_NON_STANDARD_ToolsEbpVideoTagsUpdateV30SystemTagNames = 'GAME_NON_STANDARD';
    public const IAA_ONLY_ToolsEbpVideoTagsUpdateV30SystemTagNames = 'IAA_ONLY';

    public const ALLOWED_VALUES = [
        self::GAME_NON_STANDARD_ToolsEbpVideoTagsUpdateV30SystemTagNames,
        self::IAA_ONLY_ToolsEbpVideoTagsUpdateV30SystemTagNames,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsEbpVideoTagsUpdateV30SystemTagNames', $value));
        }
        return (string) $value;
    }
}
