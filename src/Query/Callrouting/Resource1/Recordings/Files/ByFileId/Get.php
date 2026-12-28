<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Callrouting\Resource1\Recordings\Files\ByFileId;

use \InfobipSDK\Enums\Callrouting\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
