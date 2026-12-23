<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundThingsEventContentActionResults;
use \InfobipSDK\Enums\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundThingsEventContent extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundContentType $type;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaInboundThingsEventContentActionResults $actionResults;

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
