<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventPayloadSessionEndedRawPayloadEndedByType;
use \SDKRuntime\Models\DTO;

final class EventPayloadSessionEndedRawPayload extends DTO
{
    public EventPayloadSessionEndedRawPayloadEndedByType $endedByType;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public string $sessionEnd;

    public string $sessionId;

    public string $sessionLength;

    public string $sessionStart;

    public string $sessionType;

    public string $utmCampaign;

    public string $utmContent;

    public string $utmMedium;

    public string $utmSource;

    public string $utmTerm;
}
