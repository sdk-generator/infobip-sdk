<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CallLinkDestination, RecordingLocation, RecordingSortColumn, SortDirection};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetCallLinkRecordingsQuery extends QueryParams
{
    public string $callLinkConfigId;

    public string $callLinkId;

    public string $destinationData;

    public CallLinkDestination $destinationType;

    public RecordingLocation $location;

    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $size;

    public RecordingSortColumn $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
