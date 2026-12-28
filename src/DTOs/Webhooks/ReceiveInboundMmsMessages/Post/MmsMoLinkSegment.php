<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundMmsMessages\Post;

use \SDKRuntime\Models\DTO;

final class MmsMoLinkSegment extends DTO
{
    public string $contentType;

    public string $url;
}
