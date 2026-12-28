<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CallResponseType, WhatsAppInboundMessageContentType};
use \SDKRuntime\Models\DTO;

final class WhatsAppCallReplyInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public CallResponseType $callResponseType;

    public string $expiration;
}
