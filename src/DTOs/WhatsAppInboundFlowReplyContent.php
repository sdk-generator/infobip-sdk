<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppInboundFlowReplyContentResponse;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundFlowReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context4 $context;

    public WhatsAppInboundFlowReplyContentResponse $response;

    #[Length(min: 1)]
    public string $text;
}
