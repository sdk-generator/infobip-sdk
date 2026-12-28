<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

use \SDKRuntime\Request\UriParams;

final class Status extends UriParams
{
    public string $sender;

    public string $templateName;
}
