<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Messenger\Resource1\Pages\ByPageId\Subscriptions;

use \SDKRuntime\Request\UriParams;

final class ByNotificationMessagesToken extends UriParams
{
    public string $notificationMessagesToken;

    public string $pageId;
}
