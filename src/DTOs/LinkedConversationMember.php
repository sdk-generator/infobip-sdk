<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ConversationChannel, ConversationStatus};
use \SDKRuntime\Models\DTO;

final class LinkedConversationMember extends DTO
{
    public string $agentId;

    public ConversationChannel $channel;

    public string $conversationId;

    public string $createdAt;

    public string $customerDisplayName;

    public ConversationStatus $status;

    public string $topic;

    public string $updatedAt;
}
