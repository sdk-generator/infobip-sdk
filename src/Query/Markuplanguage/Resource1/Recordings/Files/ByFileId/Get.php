<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Markuplanguage\Resource1\Recordings\Files\ByFileId;

use \InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
