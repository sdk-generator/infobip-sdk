<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class IdPathbd904b3b extends UriParams
{
    #[Required, Length(min: 1)]
    public string $id;
}
