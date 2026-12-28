<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Zalo\Resource2\Sender\BySender\Templates;

use \SDKRuntime\Request\UriParams;

final class ByTemplateName extends UriParams
{
    public string $sender;

    public int $templateName;
}
