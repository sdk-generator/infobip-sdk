<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesAPITemplateMessage\{Destinations, Failover};
use \InfobipSDK\Enums\OutboundTemplateChannel;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesAPITemplateMessage extends DTO
{
    #[Required]
    public OutboundTemplateChannel $channel;

    public MessagesApiTemplateMessageContent $content;

    #[Required, Length(min: 1)]
    public Destinations $destinations;

    public Failover $failover;

    public MessagesApiMessageOptions $options;

    public string $sender;

    #[Required]
    public MessagesApiTemplate $template;

    public MessagesApiWebhooks $webhooks;
}
