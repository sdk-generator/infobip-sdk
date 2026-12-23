<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class SessionIdWidgetIdPath extends UriParams
{
    #[Required]
    public string $sessionId;

    #[Required]
    public string $widgetId;
}
