<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceReport extends DTO
{
    public string $answerTime;

    public string $bulkId;

    public string $callbackData;

    public string $doneAt;

    public string $dtmfCodes;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceError $error;

    public float $fileDuration;

    public string $mccMnc;

    public string $messageId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aPrice $price;

    public string $recordedAudioFileUrl;

    public string $scenarioId;

    public string $scenarioName;

    public string $sentAt;

    public string $startTime;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSingleMessageStatus $status;

    public string $to;
}
