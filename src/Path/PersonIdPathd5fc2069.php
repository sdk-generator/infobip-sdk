<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class PersonIdPathd5fc2069 extends UriParams
{
    #[Required, Range(min: 1)]
    public int $personId;
}
