<?php
declare(strict_types=1);

namespace InfobipSDK\Query\CallLink\Resource1\Recordings\ById;

use \InfobipSDK\Enums\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public RecordingLocation $location;
}
