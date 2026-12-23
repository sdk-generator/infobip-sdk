<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ReactionActionType, WhatsAppInboundContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundReactionContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public ReactionActionType $action;

    public Context4 $context;

    public string $emoji;
}
