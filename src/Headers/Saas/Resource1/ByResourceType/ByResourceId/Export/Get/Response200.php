<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Saas\Resource1\ByResourceType\ByResourceId\Export\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('Content-Disposition')]
    public string $ContentDisposition;
}
