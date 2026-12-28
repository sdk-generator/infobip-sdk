<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppInboundFlowReplyContent\Response;
use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Context;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundFlowReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    public Response $response;

    #[Required, Length(min: 1)]
    public string $text;
}
