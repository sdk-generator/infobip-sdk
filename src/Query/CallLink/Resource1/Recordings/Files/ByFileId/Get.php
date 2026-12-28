<?php
declare(strict_types=1);

namespace InfobipSDK\Query\CallLink\Resource1\Recordings\Files\ByFileId;

use \InfobipSDK\Enums\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
