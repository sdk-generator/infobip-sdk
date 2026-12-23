<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection,
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingLocation,
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingSortColumn
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class SearchCallRoutingRecordingQuery extends QueryParams
{
    public string $correlationId;

    public string $endpointType;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingLocation $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $phoneNumber;

    public string $routeId;

    public string $routeName;

    public string $sipTrunkId;

    public string $sipUsername;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingSortColumn $sortBy;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;

    public string $webrtcIdentity;
}
