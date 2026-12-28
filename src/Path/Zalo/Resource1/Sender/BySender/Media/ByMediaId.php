<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Zalo\Resource1\Sender\BySender\Media;

use \SDKRuntime\Request\UriParams;

final class ByMediaId extends UriParams
{
    public string $mediaId;

    public string $sender;
}
