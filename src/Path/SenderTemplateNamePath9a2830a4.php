<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class SenderTemplateNamePath9a2830a4 extends UriParams
{
    #[Required]
    public string $sender;

    #[Required]
    public int $templateName;
}
