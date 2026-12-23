<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CallEndpointType, RecordingLocation3};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetConferencesRecordingsQuery extends QueryParams
{
    public string $applicationId;

    public string $callEndpointIdentifier;

    public CallEndpointType $callEndpointType;

    public string $callId;

    public string $callsConfigurationId;

    public bool $composition;

    public string $conferenceId;

    public string $conferenceName;

    public string $endTimeBefore;

    public string $entityId;

    public RecordingLocation3 $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $startTimeAfter;
}
