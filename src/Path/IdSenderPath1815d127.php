<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Request\UriParams;

final class IdSenderPath1815d127 extends UriParams
{
    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $id;

    #[Required]
    public string $sender;
}
