<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Context\Resource1\Memories\Person;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByPersonId extends UriParams
{
    #[Range(min: 1)]
    public int $personId;
}
