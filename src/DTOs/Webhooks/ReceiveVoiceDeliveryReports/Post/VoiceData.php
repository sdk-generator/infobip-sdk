<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveVoiceDeliveryReports\Post;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class VoiceData extends DTO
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

    public IvrData $ivr;

    public string $startTime;
}
