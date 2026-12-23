<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ConversationEventChannel, ConversationEventType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ConversationEventApiRequest extends DTO
{
    #[Required]
    public ConversationEventChannel $channel;

    #[Required, Length(min: 1)]
    public string $from;

    #[Required, Length(min: 1)]
    public string $to;

    #[Required]
    public ConversationEventType $type;
}
