<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type2;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aChannelDataCreated extends DTO
{
    public string $appId;

    public string $appVersion;

    public string $firstName;

    public string $gender;

    public string $lastName;

    public string $locale;

    public string $os;

    public string $osVersion;

    public string $preferred;

    public string $pushAppId;

    public string $pushRegId;

    public string $regId;

    public string $sdkVersion;

    public string $source;

    public string $sourceId;

    public string $timezone;

    public Type2 $type;

    public string $value;
}
