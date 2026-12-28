<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Calls;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Request\UriParams;

final class Disable extends UriParams
{
    #[Pattern('[0-9]+'), Length(min: 1, max: 15)]
    public string $sender;
}
