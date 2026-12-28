<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Whatsapp\Resource1\Senders\BySender\Media\ByMediaId\Head;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('Content-Length')]
    public string $ContentLength;
}
