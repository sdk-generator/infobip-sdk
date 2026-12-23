<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class VoiceReport2 extends DTO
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

    public Error4 $error;

    public float $fileDuration;

    public string $mccMnc;

    public string $messageId;

    public Price7 $price;

    public string $scenarioId;

    public string $scenarioName;

    public string $sentAt;

    public string $startTime;

    public Status6 $status;

    public string $to;

    public string $transcribedAudioFileUrl;
}
