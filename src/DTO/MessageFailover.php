<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\OutboundMessageChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageFailover extends DTO
{
    #[Required]
    public OutboundMessageChannel $channel;

    public MessagesApiMessageContent $content;

    public string $sender;

    public ValidityPeriod3 $validityPeriod;
}
