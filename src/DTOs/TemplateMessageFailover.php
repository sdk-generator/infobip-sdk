<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post\ValidityPeriod;
use \InfobipSDK\Enums\OutboundTemplateChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateMessageFailover extends DTO
{
    #[Required]
    public OutboundTemplateChannel $channel;

    public MessagesApiTemplateMessageContent $content;

    public string $sender;

    #[Required]
    public MessagesApiTemplate $template;

    public ValidityPeriod $validityPeriod;
}
