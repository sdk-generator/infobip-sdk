<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundContentType;
use \SDKRuntime\Models\DTO;

final class ViberBotInboundConversationStartedContent extends DTO
{
    public ViberBotInboundContentType $type;

    public string $context;

    public string $conversationType;

    public string $messageToken;

    public bool $subscribed;

    public int $timestamp;

    public ViberBotUser $user;
}
