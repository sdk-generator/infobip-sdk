<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class NotificationMessagesTokenPageIdPath extends UriParams
{
    #[Required]
    public string $notificationMessagesToken;

    #[Required]
    public string $pageId;
}
