<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ConversationPriority, PatchConversationApiRequestStatus};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PatchConversationApiRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $agentId;

    public ConversationPriority $priority;

    #[Length(min: 0, max: 255)]
    public string $queueId;

    public PatchConversationApiRequestStatus $status;

    #[Length(min: 0, max: 4000)]
    public string $summary;

    #[Length(min: 0, max: 1000)]
    public string $topic;
}
