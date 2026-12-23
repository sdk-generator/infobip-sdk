<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundCallPermissionReplyContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public CallPermissionReply $callPermissionReply;

    public Context4 $context;
}
