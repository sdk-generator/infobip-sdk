<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ReactionAction, WhatsAppInboundContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundReactionContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public ReactionAction $action;

    public Context4 $context;

    public string $emoji;
}
