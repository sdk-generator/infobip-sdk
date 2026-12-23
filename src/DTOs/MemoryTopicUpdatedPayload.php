<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MemoryTopicUpdatedPayloadTopics;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemoryTopicUpdatedPayload extends DTO
{
    #[Required]
    public MemoryInteractionContext $interaction;

    public Journey $journey;

    public string $outcome;

    public string $outcomeReason;

    #[Required]
    public Person $person;

    #[Required]
    public MemoryTopicUpdatedPayloadTopics $topics;

    public string $updatedAt;
}
