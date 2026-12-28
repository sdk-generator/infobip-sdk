<?php
declare(strict_types=1);

namespace InfobipSDK\Query\CallLink\Resource1\Recordings;

use \InfobipSDK\Enums\{CallLinkDestination, RecordingLocation, SortDirection};
use \InfobipSDK\Enums\CallLink\Resource1\Recordings\Get\RecordingSortColumn;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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
