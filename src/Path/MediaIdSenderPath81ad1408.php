<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class MediaIdSenderPath81ad1408 extends UriParams
{
    #[Required, Length(min: 1)]
    public string $mediaId;

    #[Required]
    public string $sender;
}
