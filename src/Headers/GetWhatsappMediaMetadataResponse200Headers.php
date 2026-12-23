<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class GetWhatsappMediaMetadataResponse200Headers extends Headers
{
    #[Wire('Content-Length')]
    public string $ContentLength;
}
