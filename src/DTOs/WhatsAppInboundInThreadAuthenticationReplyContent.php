<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Context;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundInThreadAuthenticationReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    #[Required]
    public InThreadAuthenticationReply $inThreadAuthenticationReply;
}
