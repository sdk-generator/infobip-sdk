<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MachineDetectionResult,
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingStatus
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cStatusRequest extends DTO
{
    public string $action;

    public string $answeredTime;

    #[Format('int32')]
    public int $calculatedDuration;

    public string $clientReferenceId;

    public string $correlationId;

    public string $currency;

    #[Format('int32')]
    public int $duration;

    public string $fileID;

    public string $fileUrl;

    public string $from;

    #[Format('int32')]
    public int $inboundDuration;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MachineDetectionResult $machineDetectionResult;

    public string $nmCorrelationId;

    public float $pricePerSecond;

    public bool $recordCalleeAnnouncement;

    public string $recordingFileId;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingStatus $recordingStatus;

    public string $ringingTime;

    public string $status;

    public string $to;

    public string $transferTo;
}
