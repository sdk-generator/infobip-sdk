<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class MessageIdSenderPath extends UriParams
{
    #[Required]
    public string $messageId;

    #[Required]
    public string $sender;
}
