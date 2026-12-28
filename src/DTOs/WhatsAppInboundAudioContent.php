<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Context;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundAudioContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public string $caption;

    public Context $context;

    #[Required, Length(min: 1)]
    public string $url;
}
