<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Viber\Resource1\Senders\BySender\Templates;

use \SDKRuntime\Request\UriParams;

final class ByTemplateId extends UriParams
{
    public string $sender;

    public string $templateId;
}
