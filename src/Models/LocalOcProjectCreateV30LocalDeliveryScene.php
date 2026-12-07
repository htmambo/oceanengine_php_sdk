<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30LocalDeliveryScene
{
    public const EXTERNAL_LocalOcProjectCreateV30LocalDeliveryScene = 'EXTERNAL';

    public const ALLOWED_VALUES = [
        self::EXTERNAL_LocalOcProjectCreateV30LocalDeliveryScene,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30LocalDeliveryScene', $value));
        }
        return (string) $value;
    }
}
