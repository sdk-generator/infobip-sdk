<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingLocation,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection,
    N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eCallType,
    N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eRecordingSortColumn
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetWebrtcRecordingsQuery extends QueryParams
{
    public string $applicationId;

    public N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eCallType $callType;

    public string $entityId;

    public string $identity;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RecordingLocation $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $phoneNumber;

    public string $roomId;

    public string $roomName;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $size;

    public N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eRecordingSortColumn $sortBy;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
