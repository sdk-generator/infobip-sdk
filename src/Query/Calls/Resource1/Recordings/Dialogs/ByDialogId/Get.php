<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\Recordings\Dialogs\ByDialogId;

use \InfobipSDK\Enums\Calls\RecordingLocation;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public RecordingLocation $location;
}
