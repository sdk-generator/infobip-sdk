<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundMmsMessages\Post;

use \SDKRuntime\Models\DTO;

final class MmsMoTextSegment extends DTO
{
    public string $contentType;

    public string $value;
}
