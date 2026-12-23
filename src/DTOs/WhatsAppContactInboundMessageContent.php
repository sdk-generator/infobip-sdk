<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppContactInboundMessageContentContacts;
use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppContactInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public WhatsAppContactInboundMessageContentContacts $contacts;
}
