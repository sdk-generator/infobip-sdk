<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class SenderTemplateNamePathc478f412 extends UriParams
{
    #[Required]
    public string $sender;

    #[Required]
    public string $templateName;
}
