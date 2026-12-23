<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class SenderTemplateNamePath752e2353 extends UriParams
{
    #[Required]
    public string $sender;

    #[Required, Length(min: 1, max: 20)]
    public string $templateName;
}
