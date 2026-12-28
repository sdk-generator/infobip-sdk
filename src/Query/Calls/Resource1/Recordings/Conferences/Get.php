<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\Recordings\Conferences;

use \InfobipSDK\Enums\CallEndpointType;
use \InfobipSDK\Enums\Calls\Resource1\Recordings\Calls\Get\RecordingLocation;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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

    public RecordingLocation $location;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $startTimeAfter;
}
