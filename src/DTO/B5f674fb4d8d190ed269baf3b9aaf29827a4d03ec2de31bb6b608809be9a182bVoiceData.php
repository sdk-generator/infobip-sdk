<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B5f674fb4d8d190ed269baf3b9aaf29827a4d03ec2de31bb6b608809be9a182bVoiceData extends DTO
{
    public string $answerTime;

    public string $answeredBy;

    public string $callRecordingFileId;

    #[Format('int32')]
    public int $chargedDuration;

    public string $direction;

    public string $dtmfCodes;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public string $feature;

    public float $fileDuration;

    public B5f674fb4d8d190ed269baf3b9aaf29827a4d03ec2de31bb6b608809be9a182bIvrData $ivr;

    public string $startTime;
}
