<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CallType, RecordingLocation, RecordingSortColumn3, SortDirection};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetWebrtcRecordingsQuery extends QueryParams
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

    public RecordingSortColumn3 $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
