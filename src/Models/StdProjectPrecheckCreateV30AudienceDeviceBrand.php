<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceDeviceBrand
{
    public const Enum_360_StdProjectPrecheckCreateV30AudienceDeviceBrand = '360';
    public const APPLE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'APPLE';
    public const CHINAMOBILE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'CHINAMOBILE';
    public const COOLPAD_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'COOLPAD';
    public const GIONEE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'GIONEE';
    public const GOOGLE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'GOOGLE';
    public const HISENSE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'HISENSE';
    public const HONOR_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'HONOR';
    public const HTC_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'HTC';
    public const HUAWEI_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'HUAWEI';
    public const LENOVO_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'LENOVO';
    public const LETV_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'LETV';
    public const LG_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'LG';
    public const MEIZU_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'MEIZU';
    public const MOTO_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'MOTO';
    public const NOKIA_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'NOKIA';
    public const NUBIA_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'NUBIA';
    public const ONEPLUS_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'ONEPLUS';
    public const OPPO_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'OPPO';
    public const PEPPER_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'PEPPER';
    public const QIKU_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'QIKU';
    public const SAMSUNG_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'SAMSUNG';
    public const SMARTISAN_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'SMARTISAN';
    public const SONY_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'SONY';
    public const TCL_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'TCL';
    public const VIVO_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'VIVO';
    public const XIAOMI_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'XIAOMI';
    public const ZTE_StdProjectPrecheckCreateV30AudienceDeviceBrand = 'ZTE';

    public const ALLOWED_VALUES = [
        self::Enum_360_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::APPLE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::CHINAMOBILE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::COOLPAD_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::GIONEE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::GOOGLE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::HISENSE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::HONOR_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::HTC_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::HUAWEI_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::LENOVO_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::LETV_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::LG_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::MEIZU_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::MOTO_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::NOKIA_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::NUBIA_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::ONEPLUS_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::OPPO_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::PEPPER_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::QIKU_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::SAMSUNG_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::SMARTISAN_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::SONY_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::TCL_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::VIVO_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::XIAOMI_StdProjectPrecheckCreateV30AudienceDeviceBrand,
        self::ZTE_StdProjectPrecheckCreateV30AudienceDeviceBrand,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceDeviceBrand', $value));
        }
        return (string) $value;
    }
}
