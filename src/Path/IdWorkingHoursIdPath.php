<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class IdWorkingHoursIdPath extends UriParams
{
    #[Required, Length(min: 1)]
    public string $id;

    #[Required, Length(min: 1)]
    public string $workingHoursId;
}
