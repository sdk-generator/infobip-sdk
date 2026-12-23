<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cReactionType,
    E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundContentType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fReactionActionType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReactionContent extends DTO
{
    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundContentType $type;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fReactionActionType $action;

    public string $aiEmojiUrl;

    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cContext $context;

    #[Length(min: 1)]
    public string $conversationId;

    public string $emoji;

    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cReactionType $reactionType;
}
