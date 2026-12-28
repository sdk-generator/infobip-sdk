<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\Recordings\Files\ByFileId;

use \InfobipSDK\Enums\Calls\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public RecordingLocation $location;
}
