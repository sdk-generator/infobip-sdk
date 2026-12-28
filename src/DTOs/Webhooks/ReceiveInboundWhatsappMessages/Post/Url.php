<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \SDKRuntime\Models\DTO;

final class Url extends DTO
{
    public string $type;

    public string $url;
}
