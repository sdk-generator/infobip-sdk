<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesAPIMessage\{Destinations, Failover};
use \InfobipSDK\Enums\OutboundMessageChannel;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesAPIMessage extends DTO
{
    #[Required]
    public OutboundMessageChannel $channel;

    #[Required]
    public MessagesApiMessageContent $content;

    #[Required, Length(min: 1)]
    public Destinations $destinations;

    public Failover $failover;

    public MessagesApiMessageOptions $options;

    public string $sender;

    public MessagesApiWebhooks $webhooks;
}
