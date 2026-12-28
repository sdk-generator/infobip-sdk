<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Resource1\Reports\Get;

use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class VoiceData extends DTO
{
    public string $answerTime;

    public string $answeredBy;

    public string $callRecordingFileId;

    #[Format('int32')]
    public int $chargedDuration;

    public CallDirection $direction;

    public string $dtmfCodes;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public string $feature;

    public float $fileDuration;

    public IvrData $ivr;

    public string $startTime;
}
