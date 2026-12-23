<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaInboundThingsEventContentActionResults;
use \InfobipSDK\Enums\LineOaInboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaInboundThingsEventContent extends DTO
{
    #[Required]
    public LineOaInboundContentType $type;

    public LineOaInboundThingsEventContentActionResults $actionResults;

    public string $bleNotificationPayload;

    #[Length(min: 1)]
    public string $deviceId;

    public int $endTime;

    public string $errorReason;

    #[Length(min: 1)]
    public string $replyToken;

    public string $resultCode;

    #[Format('int32')]
    public int $revision;

    public string $scenarioId;

    public int $startTime;

    public int $timestamp;
}
