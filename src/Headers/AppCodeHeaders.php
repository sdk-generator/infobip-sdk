<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\Headers;

final class AppCodeHeaders extends Headers
{
    #[Required]
    public string $AppCode;
}
