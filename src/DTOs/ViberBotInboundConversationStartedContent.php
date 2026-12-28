<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberBotInboundConversationStartedContent extends DTO
{
    public ViberBotInboundContentType $type;

    public string $context;

    public string $conversationType;

    #[Required]
    public string $messageToken;

    public bool $subscribed;

    #[Required]
    public int $timestamp;

    public ViberBotUser $user;
}
