<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceCarrier
{
    public const MOBILE_StdProjectPrecheckCreateV30AudienceCarrier = 'MOBILE';
    public const TELCOM_StdProjectPrecheckCreateV30AudienceCarrier = 'TELCOM';
    public const UNICOM_StdProjectPrecheckCreateV30AudienceCarrier = 'UNICOM';

    public const ALLOWED_VALUES = [
        self::MOBILE_StdProjectPrecheckCreateV30AudienceCarrier,
        self::TELCOM_StdProjectPrecheckCreateV30AudienceCarrier,
        self::UNICOM_StdProjectPrecheckCreateV30AudienceCarrier,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceCarrier', $value));
        }
        return (string) $value;
    }
}
