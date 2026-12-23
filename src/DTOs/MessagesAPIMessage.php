<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MessagesAPIMessageDestinations, MessagesAPIMessageFailover};
use \InfobipSDK\Enums\OutboundMessageChannel;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesAPIMessage extends DTO
{
    #[Required]
    public OutboundMessageChannel $channel;

    #[Required]
    public MessagesApiMessageContent $content;

    #[Required, Items(min: 1)]
    public MessagesAPIMessageDestinations $destinations;

    public MessagesAPIMessageFailover $failover;

    public MessagesApiMessageOptions $options;

    public string $sender;

    public MessagesApiWebhooks $webhooks;
}
