<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class MediaIdSenderPath759ea917 extends UriParams
{
    #[Required]
    public string $mediaId;

    #[Required]
    public string $sender;
}
