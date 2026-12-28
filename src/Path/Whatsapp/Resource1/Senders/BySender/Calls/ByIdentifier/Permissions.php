<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Calls\ByIdentifier;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Request\UriParams;

final class Permissions extends UriParams
{
    #[Pattern('^([0-9]{1,15}|[A-Z]{2}\\..*)$')]
    public string $identifier;

    #[Pattern('[0-9]+'), Length(min: 1, max: 15)]
    public string $sender;
}
