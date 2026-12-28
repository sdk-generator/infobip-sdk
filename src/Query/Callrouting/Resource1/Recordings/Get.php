<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Callrouting\Resource1\Recordings;

use \InfobipSDK\Enums\SortDirection;
use \InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get\{RecordingLocation, RecordingSortColumn};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $correlationId;

    public string $endpointType;

    public RecordingLocation $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $phoneNumber;

    public string $routeId;

    public string $routeName;

    public string $sipTrunkId;

    public string $sipUsername;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public RecordingSortColumn $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;

    public string $webrtcIdentity;
}
