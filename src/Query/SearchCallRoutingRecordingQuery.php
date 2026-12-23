<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{RecordingLocation2, RecordingSortColumn2, SortDirection};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class SearchCallRoutingRecordingQuery extends QueryParams
{
    public string $correlationId;

    public string $endpointType;

    public RecordingLocation2 $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $phoneNumber;

    public string $routeId;

    public string $routeName;

    public string $sipTrunkId;

    public string $sipUsername;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public RecordingSortColumn2 $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;

    public string $webrtcIdentity;
}
