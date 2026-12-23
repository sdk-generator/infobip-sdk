<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmInboundContentType;
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmInboundIgPostContent extends DTO
{
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmInboundContentType $type;

    public string $mediaId;

    public string $title;

    public string $url;
}
