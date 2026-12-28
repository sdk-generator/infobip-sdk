<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundTiktokMessages\Post\Context;
use \InfobipSDK\Enums\{ReactionAction, ReactionType, TikTokInboundContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokInboundReactionContent extends DTO
{
    public TikTokInboundContentType $type;

    #[Required]
    public ReactionAction $action;

    public string $aiEmojiUrl;

    public Context $context;

    #[Required, Length(min: 1)]
    public string $conversationId;

    public string $emoji;

    #[Required]
    public ReactionType $reactionType;
}
