<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Livechat\Resource1\Widgets\ByWidgetId\Sessions;

final class BySessionId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sessionId',
        'widgetId',
    ];

    public string $sessionId;
    public string $widgetId;

    public function __construct(string $sessionId, string $widgetId)
    {
        $this->sessionId = $sessionId;
        $this->widgetId = $widgetId;
        $this->validateLevel('request');
    }
}
