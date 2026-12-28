<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Register extends UriParams
{
    public string $sender;

    #[Length(min: 1, max: 20)]
    public string $templateName;
}
