<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MessagesAPITemplateMessageDestinations, MessagesAPITemplateMessageFailover};
use \InfobipSDK\Enums\OutboundTemplateChannel;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesAPITemplateMessage extends DTO
{
    #[Required]
    public OutboundTemplateChannel $channel;

    public MessagesApiTemplateMessageContent $content;

    #[Required, Items(min: 1)]
    public MessagesAPITemplateMessageDestinations $destinations;

    public MessagesAPITemplateMessageFailover $failover;

    public MessagesApiMessageOptions $options;

    public string $sender;

    #[Required]
    public MessagesApiTemplate $template;

    public MessagesApiWebhooks $webhooks;
}
