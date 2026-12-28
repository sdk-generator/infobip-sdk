<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoMessage\Type;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class FileMessage extends DTO
{
    public Type $type;

    #[RequestOnly]
    public string $fileName;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public string $trackingData;

    #[RequestOnly]
    public string $url;
}
