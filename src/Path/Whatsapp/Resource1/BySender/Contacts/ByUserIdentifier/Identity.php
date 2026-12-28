<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier;

use \SDKRuntime\Request\UriParams;

final class Identity extends UriParams
{
    public string $sender;

    public string $userIdentifier;
}
