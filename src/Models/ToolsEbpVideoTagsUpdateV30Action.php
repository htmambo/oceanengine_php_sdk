<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ToolsEbpVideoTagsUpdateV30Action
{
    public const ADD_ToolsEbpVideoTagsUpdateV30Action = 'ADD';
    public const REMOVE_ToolsEbpVideoTagsUpdateV30Action = 'REMOVE';

    public const ALLOWED_VALUES = [
        self::ADD_ToolsEbpVideoTagsUpdateV30Action,
        self::REMOVE_ToolsEbpVideoTagsUpdateV30Action,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ToolsEbpVideoTagsUpdateV30Action', $value));
        }
        return (string) $value;
    }
}
