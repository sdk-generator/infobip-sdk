<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AccountKeyKeyPath extends UriParams
{
    #[Required]
    public string $accountKey;

    #[Required]
    public string $key;
}
