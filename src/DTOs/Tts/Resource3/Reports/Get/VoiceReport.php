<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Reports\Get;

use \InfobipSDK\DTOs\VoiceError;
use \InfobipSDK\DTOs\Tts\Resource3\Logs\Get\{Price, SingleMessageStatus};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class VoiceReport extends DTO
{
    public string $answerTime;

    public string $bulkId;

    public string $callbackData;

    public string $doneAt;

    public string $dtmfCodes;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public VoiceError $error;

    public float $fileDuration;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $recordedAudioFileUrl;

    public string $scenarioId;

    public string $scenarioName;

    public string $sentAt;

    public string $startTime;

    public SingleMessageStatus $status;

    public string $to;
}
