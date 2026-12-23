<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdSenderPath1041a888 extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public string $sender;
}
