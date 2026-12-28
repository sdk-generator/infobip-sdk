<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Callrouting\Resource1\Recordings;

use \InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get\RecordingLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public string $correlationId;

    public RecordingLocation $location;
}
