<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30DataFeedbackResultsStatus
{
    public const FAILED_StdProjectPrecheckCreateV30DataFeedbackResultsStatus = 'FAILED';
    public const SUCCESS_StdProjectPrecheckCreateV30DataFeedbackResultsStatus = 'SUCCESS';
    public const UNKNOW_StdProjectPrecheckCreateV30DataFeedbackResultsStatus = 'UNKNOW';

    public const ALLOWED_VALUES = [
        self::FAILED_StdProjectPrecheckCreateV30DataFeedbackResultsStatus,
        self::SUCCESS_StdProjectPrecheckCreateV30DataFeedbackResultsStatus,
        self::UNKNOW_StdProjectPrecheckCreateV30DataFeedbackResultsStatus,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30DataFeedbackResultsStatus', $value));
        }
        return (string) $value;
    }
}
