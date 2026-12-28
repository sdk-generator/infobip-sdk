<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Webrtc\Resource1\Recordings;

use \InfobipSDK\Enums\{CallType, RecordingLocation, SortDirection};
use \InfobipSDK\Enums\Webrtc\Resource1\Recordings\Get\RecordingSortColumn;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public CallType $callType;

    public string $entityId;

    public string $identity;

    public RecordingLocation $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $phoneNumber;

    public string $roomId;

    public string $roomName;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $size;

    public RecordingSortColumn $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
