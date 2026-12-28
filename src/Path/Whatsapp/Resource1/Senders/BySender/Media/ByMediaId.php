<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Media;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByMediaId extends UriParams
{
    #[Length(min: 1)]
    public string $mediaId;

    public string $sender;
}
