<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkDestination,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingLocation,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingSortColumn,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection
};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetCallLinkRecordingsQuery extends QueryParams
{
    public string $callLinkConfigId;

    public string $callLinkId;

    public string $destinationData;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkDestination $destinationType;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingLocation $location;

    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $size;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingSortColumn $sortBy;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
