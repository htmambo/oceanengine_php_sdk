<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30OneCampaignMode
{
    public const STANDARD_LocalOcProjectCreateV30OneCampaignMode = 'STANDARD';
    public const UNIVERSE_LocalOcProjectCreateV30OneCampaignMode = 'UNIVERSE';

    public const ALLOWED_VALUES = [
        self::STANDARD_LocalOcProjectCreateV30OneCampaignMode,
        self::UNIVERSE_LocalOcProjectCreateV30OneCampaignMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30OneCampaignMode', $value));
        }
        return (string) $value;
    }
}
