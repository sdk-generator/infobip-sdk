<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\UriParams;

final class SenderPath77ad72de extends UriParams
{
    #[Required, Pattern('\\d+')]
    public string $sender;
}
