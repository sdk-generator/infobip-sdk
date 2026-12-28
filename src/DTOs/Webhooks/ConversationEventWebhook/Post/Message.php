<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ConversationEventWebhook\Post;

use \stdClass;
use \InfobipSDK\DTOs\SocialContext;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Message extends DTO
{
    #[Required]
    public string $channel;

    public stdClass $content;

    #[Required]
    public string $conversationId;

    public string $createdAt;

    #[Required]
    public string $from;

    #[Required]
    public string $id;

    #[Required]
    public string $messageId;

    public SocialContext $socialContext;

    #[Required]
    public string $to;

    public string $updatedAt;
}
