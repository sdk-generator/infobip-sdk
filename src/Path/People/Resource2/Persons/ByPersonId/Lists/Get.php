<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource2\Persons\ByPersonId\Lists;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class Get extends UriParams
{
    #[Range(min: 1)]
    public int $personId;
}
