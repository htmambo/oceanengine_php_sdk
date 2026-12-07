<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30DeepBidType
{
    public const ALI_FL_StdProjectPrecheckCreateV30DeepBidType = 'ALI_FL';
    public const AUTO_MIN_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType = 'AUTO_MIN_SECOND_STAGE';
    public const BID_PER_ACTION_StdProjectPrecheckCreateV30DeepBidType = 'BID_PER_ACTION';
    public const DEEP_BID_DEFAULT_StdProjectPrecheckCreateV30DeepBidType = 'DEEP_BID_DEFAULT';
    public const DEEP_BID_MIN_StdProjectPrecheckCreateV30DeepBidType = 'DEEP_BID_MIN';
    public const DEEP_BID_PACING_StdProjectPrecheckCreateV30DeepBidType = 'DEEP_BID_PACING';
    public const DEEP_BID_TYPE_RETENTION_DAYS_StdProjectPrecheckCreateV30DeepBidType = 'DEEP_BID_TYPE_RETENTION_DAYS';
    public const FIRST_AND_SEVEN_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType = 'FIRST_AND_SEVEN_PAY_ROI';
    public const FORM_BID_StdProjectPrecheckCreateV30DeepBidType = 'FORM_BID';
    public const IAAP_ROI_24_H_AND_7_D_StdProjectPrecheckCreateV30DeepBidType = 'IAAP_ROI_24H_AND_7D';
    public const IAAP_SEVEN_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType = 'IAAP_SEVEN_ROI_COEFFICIENT';
    public const LOAN_ROI_StdProjectPrecheckCreateV30DeepBidType = 'LOAN_ROI';
    public const MIN_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType = 'MIN_SECOND_STAGE';
    public const NET_ORDER_StdProjectPrecheckCreateV30DeepBidType = 'NET_ORDER';
    public const NET_ORDER_ROI_StdProjectPrecheckCreateV30DeepBidType = 'NET_ORDER_ROI';
    public const PACING_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType = 'PACING_SECOND_STAGE';
    public const PER_AND_SEVEN_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType = 'PER_AND_SEVEN_PAY_ROI';
    public const PHONE_CONNECT_BID_StdProjectPrecheckCreateV30DeepBidType = 'PHONE_CONNECT_BID';
    public const ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType = 'ROI_COEFFICIENT';
    public const ROI_DIRECT_MAIL_StdProjectPrecheckCreateV30DeepBidType = 'ROI_DIRECT_MAIL';
    public const ROI_PACING_StdProjectPrecheckCreateV30DeepBidType = 'ROI_PACING';
    public const ROI_THREE_StdProjectPrecheckCreateV30DeepBidType = 'ROI_THREE';
    public const RTA_DOUBLE_BID_StdProjectPrecheckCreateV30DeepBidType = 'RTA_DOUBLE_BID';
    public const SEVEN_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType = 'SEVEN_ROI_COEFFICIENT';
    public const SMARTBID_StdProjectPrecheckCreateV30DeepBidType = 'SMARTBID';
    public const SOCIAL_ROI_StdProjectPrecheckCreateV30DeepBidType = 'SOCIAL_ROI';
    public const THIRTY_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType = 'THIRTY_ROI_COEFFICIENT';
    public const INSURANCE_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType = 'INSURANCE_PAY_ROI';
    public const FOURTEEN_ROI_StdProjectPrecheckCreateV30DeepBidType = 'FOURTEEN_ROI';

    public const ALLOWED_VALUES = [
        self::ALI_FL_StdProjectPrecheckCreateV30DeepBidType,
        self::AUTO_MIN_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType,
        self::BID_PER_ACTION_StdProjectPrecheckCreateV30DeepBidType,
        self::DEEP_BID_DEFAULT_StdProjectPrecheckCreateV30DeepBidType,
        self::DEEP_BID_MIN_StdProjectPrecheckCreateV30DeepBidType,
        self::DEEP_BID_PACING_StdProjectPrecheckCreateV30DeepBidType,
        self::DEEP_BID_TYPE_RETENTION_DAYS_StdProjectPrecheckCreateV30DeepBidType,
        self::FIRST_AND_SEVEN_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::FORM_BID_StdProjectPrecheckCreateV30DeepBidType,
        self::IAAP_ROI_24_H_AND_7_D_StdProjectPrecheckCreateV30DeepBidType,
        self::IAAP_SEVEN_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType,
        self::LOAN_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::MIN_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType,
        self::NET_ORDER_StdProjectPrecheckCreateV30DeepBidType,
        self::NET_ORDER_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::PACING_SECOND_STAGE_StdProjectPrecheckCreateV30DeepBidType,
        self::PER_AND_SEVEN_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::PHONE_CONNECT_BID_StdProjectPrecheckCreateV30DeepBidType,
        self::ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType,
        self::ROI_DIRECT_MAIL_StdProjectPrecheckCreateV30DeepBidType,
        self::ROI_PACING_StdProjectPrecheckCreateV30DeepBidType,
        self::ROI_THREE_StdProjectPrecheckCreateV30DeepBidType,
        self::RTA_DOUBLE_BID_StdProjectPrecheckCreateV30DeepBidType,
        self::SEVEN_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType,
        self::SMARTBID_StdProjectPrecheckCreateV30DeepBidType,
        self::SOCIAL_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::THIRTY_ROI_COEFFICIENT_StdProjectPrecheckCreateV30DeepBidType,
        self::INSURANCE_PAY_ROI_StdProjectPrecheckCreateV30DeepBidType,
        self::FOURTEEN_ROI_StdProjectPrecheckCreateV30DeepBidType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30DeepBidType', $value));
        }
        return (string) $value;
    }
}
