<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Message\ByMessageId;

use \SDKRuntime\Request\UriParams;

final class Read extends UriParams
{
    public string $messageId;

    public string $sender;
}
