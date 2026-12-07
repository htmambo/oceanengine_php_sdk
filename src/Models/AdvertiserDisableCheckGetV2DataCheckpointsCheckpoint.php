<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint
{
    public const ASSET_REMAINING_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'ASSET_REMAINING';
    public const CREDIT_DEBT_UNSETTLED_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'CREDIT_DEBT_UNSETTLED';
    public const DELIVERY_PLAN_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'DELIVERY_PLAN_IN_PROGRESS';
    public const FEIYU_ACCOUNT_NOT_CANCELABLE_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'FEIYU_ACCOUNT_NOT_CANCELABLE';
    public const NON_GRANT_BALANCE_EXISTS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'NON_GRANT_BALANCE_EXISTS';
    public const NON_REFUNDABLE_AMOUNT_EXISTS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'NON_REFUNDABLE_AMOUNT_EXISTS';
    public const ORDER_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'ORDER_IN_PROGRESS';
    public const REFUND_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint = 'REFUND_IN_PROGRESS';

    public const ALLOWED_VALUES = [
        self::ASSET_REMAINING_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::CREDIT_DEBT_UNSETTLED_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::DELIVERY_PLAN_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::FEIYU_ACCOUNT_NOT_CANCELABLE_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::NON_GRANT_BALANCE_EXISTS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::NON_REFUNDABLE_AMOUNT_EXISTS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::ORDER_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
        self::REFUND_IN_PROGRESS_AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint', $value));
        }
        return (string) $value;
    }
}
