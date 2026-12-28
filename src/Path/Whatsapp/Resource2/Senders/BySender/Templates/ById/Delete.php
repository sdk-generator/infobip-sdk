<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource2\Senders\BySender\Templates\ById;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Request\UriParams;

final class Delete extends UriParams
{
    #[Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $id;

    public string $sender;
}
