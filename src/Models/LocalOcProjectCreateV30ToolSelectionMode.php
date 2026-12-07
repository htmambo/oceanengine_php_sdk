<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30ToolSelectionMode
{
    public const OFF_LocalOcProjectCreateV30ToolSelectionMode = 'OFF';
    public const ON_LocalOcProjectCreateV30ToolSelectionMode = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_LocalOcProjectCreateV30ToolSelectionMode,
        self::ON_LocalOcProjectCreateV30ToolSelectionMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30ToolSelectionMode', $value));
        }
        return (string) $value;
    }
}
