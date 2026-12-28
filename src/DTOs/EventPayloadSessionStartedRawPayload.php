<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventPayloadSessionStartedRawPayload extends DTO
{
    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public string $sessionId;

    public string $sessionStart;

    public string $sessionType;

    public string $utmCampaign;

    public string $utmContent;

    public string $utmMedium;

    public string $utmSource;

    public string $utmTerm;
}
