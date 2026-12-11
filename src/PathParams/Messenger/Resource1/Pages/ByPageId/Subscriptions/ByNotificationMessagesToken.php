<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Messenger\Resource1\Pages\ByPageId\Subscriptions;

final class ByNotificationMessagesToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'notificationMessagesToken',
        'pageId',
    ];

    public string $notificationMessagesToken;
    public string $pageId;

    public function __construct(string $notificationMessagesToken, string $pageId)
    {
        $this->notificationMessagesToken = $notificationMessagesToken;
        $this->pageId = $pageId;
        $this->validateLevel('request');
    }
}
