<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ReactionActionType, ReactionType, TikTokInboundContentType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokInboundReactionContent extends DTO
{
    public TikTokInboundContentType $type;

    public ReactionActionType $action;

    public string $aiEmojiUrl;

    public Context3 $context;

    #[Length(min: 1)]
    public string $conversationId;

    public string $emoji;

    public ReactionType $reactionType;
}
