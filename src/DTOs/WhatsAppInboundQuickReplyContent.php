<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Context;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundQuickReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    #[Required, Length(min: 0, max: 128)]
    public string $payload;

    #[Required, Length(min: 0, max: 128)]
    public string $text;
}
