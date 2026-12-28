<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Flows extends UriParams
{
    #[Length(min: 1)]
    public string $sender;
}
