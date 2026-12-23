<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class WorkingHoursIdPath extends UriParams
{
    #[Required, Length(min: 1)]
    public string $workingHoursId;
}
