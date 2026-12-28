<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Context;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundButtonReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    #[Required, Length(min: 0, max: 256)]
    public string $id;

    #[Required, Length(min: 0, max: 20)]
    public string $title;
}
