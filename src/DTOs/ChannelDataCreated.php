<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ChannelDataCreatedType;
use \SDKRuntime\Models\DTO;

final class ChannelDataCreated extends DTO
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

    public ChannelDataCreatedType $type;

    public string $value;
}
