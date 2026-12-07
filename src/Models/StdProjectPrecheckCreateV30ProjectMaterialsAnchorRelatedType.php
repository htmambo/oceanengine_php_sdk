<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType
{
    public const AUTO_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType = 'AUTO';
    public const OFF_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType = 'OFF';
    public const SELECT_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType = 'SELECT';

    public const ALLOWED_VALUES = [
        self::AUTO_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType,
        self::OFF_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType,
        self::SELECT_StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsAnchorRelatedType', $value));
        }
        return (string) $value;
    }
}
