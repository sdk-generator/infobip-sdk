<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractionMemoryApiResponseFacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractionMemoryApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public InteractionMemoryApiResponseFacts $facts;

    #[Required]
    public string $interactionId;

    public ?MemoryTopicApiResponse $memoryTopic;

    public ?string $sentiment;

    public ?string $summary;

    #[Required]
    public string $updatedAt;
}
