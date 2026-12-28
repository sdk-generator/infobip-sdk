<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ConversationApiModelStatus, ConversationPriority};
use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ConversationApiModel extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $agentId;

    #[ResponseOnly]
    public string $closedAt;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public ConversationPriority $priority;

    #[Length(min: 0, max: 255)]
    public string $queueId;

    public ConversationApiModelStatus $status;

    #[Length(min: 0, max: 4000)]
    public string $summary;

    #[Length(min: 0, max: 1000)]
    public string $topic;

    #[ResponseOnly]
    public string $updatedAt;
}
