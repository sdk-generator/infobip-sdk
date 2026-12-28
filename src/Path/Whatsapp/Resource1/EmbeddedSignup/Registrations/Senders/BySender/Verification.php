<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\EmbeddedSignup\Registrations\Senders\BySender;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Request\UriParams;

final class Verification extends UriParams
{
    #[Pattern('\\d+')]
    public string $sender;
}
