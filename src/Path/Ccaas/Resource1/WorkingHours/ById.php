<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource1\WorkingHours;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    #[Length(min: 1)]
    public string $id;
}
