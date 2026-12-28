<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\DTOs\Error;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class VoiceReport extends DTO
{
    public string $answerTime;

    public string $bulkId;

    public string $callbackData;

    public string $doneAt;

    public string $dtmfCodes;

    public string $dtmfCodesAsJson;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public Error $error;

    public float $fileDuration;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $scenarioId;

    public string $scenarioName;

    public string $sentAt;

    public string $startTime;

    public Status $status;

    public string $to;

    public string $transcribedAudioFileUrl;
}
