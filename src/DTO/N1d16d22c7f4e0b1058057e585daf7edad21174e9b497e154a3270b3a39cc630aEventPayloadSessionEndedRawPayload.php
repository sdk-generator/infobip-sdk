<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\EndedByType;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aEventPayloadSessionEndedRawPayload extends DTO
{
    public EndedByType $endedByType;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aInvokerInfo $invoker;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPersonBasicInfo $person;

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
