<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventPayloadPageViewRawPayload extends DTO
{
    public string $asnLatitude;

    public string $asnLongitude;

    public string $browserLanguage;

    public string $browserName;

    public string $browserOS;

    public string $browserVersion;

    public string $city;

    public string $countryCode;

    public string $deviceType;

    public string $domain;

    public InvokerInfo $invoker;

    public string $pageTitle;

    public string $path;

    public PersonBasicInfo $person;

    public string $referrer;

    public string $timestamp;

    public string $url;

    public string $websiteLanguage;
}
