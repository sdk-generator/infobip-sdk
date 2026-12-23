<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppFlowReplyInboundMessageContentResponse;
use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppFlowReplyInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public WhatsAppFlowReplyInboundMessageContentResponse $response;

    public string $text;
}
