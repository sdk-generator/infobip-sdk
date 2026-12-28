<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Webhooks\ReceiveMaskedCallReport\Post\{MachineDetectionResult, RecordingStatus};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class StatusRequest extends DTO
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

    public MachineDetectionResult $machineDetectionResult;

    public string $nmCorrelationId;

    public float $pricePerSecond;

    public bool $recordCalleeAnnouncement;

    public string $recordingFileId;

    public RecordingStatus $recordingStatus;

    public string $ringingTime;

    public string $status;

    public string $to;

    public string $transferTo;
}
