<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ChannelDataDeletedType;
use \SDKRuntime\Models\DTO;

final class ChannelDataDeleted extends DTO
{
    public string $appId;

    public string $firstName;

    public string $gender;

    public string $lastName;

    public string $locale;

    public string $pushAppId;

    public string $pushRegId;

    public string $regId;

    public string $source;

    public string $sourceId;

    public string $timezone;

    public ChannelDataDeletedType $type;

    public string $value;
}
