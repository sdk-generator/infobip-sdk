<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource2\Senders\BySender\Templates\ById;

use \SDKRuntime\Request\UriParams;

final class Patch extends UriParams
{
    public string $id;

    public string $sender;
}
