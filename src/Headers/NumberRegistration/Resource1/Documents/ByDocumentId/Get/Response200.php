<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\NumberRegistration\Resource1\Documents\ByDocumentId\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('Content-Disposition')]
    public string $ContentDisposition;

    #[Wire('Content-Length')]
    public int $ContentLength;
}
