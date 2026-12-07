<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30DataFeedbackResultsStage
{
    public const CSV_StdProjectPrecheckCreateV30DataFeedbackResultsStage = 'CSV';
    public const MATERIAL_StdProjectPrecheckCreateV30DataFeedbackResultsStage = 'MATERIAL';
    public const PROJECT_StdProjectPrecheckCreateV30DataFeedbackResultsStage = 'PROJECT';
    public const PROMOTION_StdProjectPrecheckCreateV30DataFeedbackResultsStage = 'PROMOTION';

    public const ALLOWED_VALUES = [
        self::CSV_StdProjectPrecheckCreateV30DataFeedbackResultsStage,
        self::MATERIAL_StdProjectPrecheckCreateV30DataFeedbackResultsStage,
        self::PROJECT_StdProjectPrecheckCreateV30DataFeedbackResultsStage,
        self::PROMOTION_StdProjectPrecheckCreateV30DataFeedbackResultsStage,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30DataFeedbackResultsStage', $value));
        }
        return (string) $value;
    }
}
