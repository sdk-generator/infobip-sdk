<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Webrtc\Resource1\Recordings\ById\Download;

use \InfobipSDK\Enums\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
