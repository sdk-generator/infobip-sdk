<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppInboundMessagesResults;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundMessages extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public WhatsAppInboundMessagesResults $results;
}
