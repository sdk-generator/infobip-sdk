<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{BulkCallRequestArray, StringMap};
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\CallRecordingRequest;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class BulkItem extends DTO
{
    public CallRate $callRate;

    #[Required]
    public BulkCallRequestArray $callRequests;

    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    public StringMap $customData;

    public string $from;

    public MachineDetectionRequest $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public CallRecordingRequest $recording;

    public RetryOptions $retryOptions;

    public SchedulingOptions $schedulingOptions;

    #[Format('int32')]
    public int $validityPeriod;
}
