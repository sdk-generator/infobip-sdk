<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\Recordings\Conferences\ByConferenceId;

use \InfobipSDK\Enums\Calls\Resource1\Recordings\Calls\Get\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
