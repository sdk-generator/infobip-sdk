<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class SenderTemplateIdPath extends UriParams
{
    #[Required]
    public string $sender;

    #[Required]
    public string $templateId;
}
