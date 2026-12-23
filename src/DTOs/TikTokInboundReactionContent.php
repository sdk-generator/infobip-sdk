<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ReactionAction, ReactionType, TikTokInboundContentType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokInboundReactionContent extends DTO
{
    public TikTokInboundContentType $type;

    public ReactionAction $action;

    public string $aiEmojiUrl;

    public Context3 $context;

    #[Length(min: 1)]
    public string $conversationId;

    public string $emoji;

    public ReactionType $reactionType;
}
