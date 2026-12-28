<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post\ValidityPeriod;
use \InfobipSDK\Enums\OutboundMessageChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageFailover extends DTO
{
    #[Required]
    public OutboundMessageChannel $channel;

    public MessagesApiMessageContent $content;

    public string $sender;

    public ValidityPeriod $validityPeriod;
}
