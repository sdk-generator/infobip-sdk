<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiMoEventContentType, ReactionActionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventReactionContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public ReactionActionType $action;

    public string $emoji;
}
