<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Livechat\Resource1\Widgets\ByWidgetId\Sessions;

use \SDKRuntime\Request\UriParams;

final class BySessionId extends UriParams
{
    public string $sessionId;

    public string $widgetId;
}
