<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30ExternalAction
{
    public const CLUE_ACQUISITION_LocalOcProjectCreateV30ExternalAction = 'CLUE_ACQUISITION';
    public const CLUE_CONFIRM_LocalOcProjectCreateV30ExternalAction = 'CLUE_CONFIRM';
    public const CLUE_HIGH_INTENTION_LocalOcProjectCreateV30ExternalAction = 'CLUE_HIGH_INTENTION';
    public const PRIVATE_MESSAGE_LocalOcProjectCreateV30ExternalAction = 'PRIVATE_MESSAGE';

    public const ALLOWED_VALUES = [
        self::CLUE_ACQUISITION_LocalOcProjectCreateV30ExternalAction,
        self::CLUE_CONFIRM_LocalOcProjectCreateV30ExternalAction,
        self::CLUE_HIGH_INTENTION_LocalOcProjectCreateV30ExternalAction,
        self::PRIVATE_MESSAGE_LocalOcProjectCreateV30ExternalAction,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30ExternalAction', $value));
        }
        return (string) $value;
    }
}
