<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventPayloadMobileAppRawPayload extends DTO
{
    public string $appCode;

    public string $applicationVersion;

    public string $deviceManufacturer;

    public string $deviceModel;

    public InvokerInfo $invoker;

    public string $osLanguage;

    public string $osVersion;

    public PersonBasicInfo $person;

    public string $platform;

    public string $pushRegId;

    public string $sdkVersion;
}
