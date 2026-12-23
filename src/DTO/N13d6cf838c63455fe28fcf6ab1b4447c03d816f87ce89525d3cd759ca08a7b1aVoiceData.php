<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aVoiceData extends DTO
{
    public string $answerTime;

    public string $answeredBy;

    public string $callRecordingFileId;

    #[Format('int32')]
    public int $chargedDuration;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    public string $dtmfCodes;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public string $feature;

    public float $fileDuration;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIvrData $ivr;

    public string $startTime;
}
