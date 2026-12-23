<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MemoryFactsUpdatedPayloadFacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemoryFactsUpdatedPayload extends DTO
{
    #[Required]
    public MemoryFactsUpdatedPayloadFacts $facts;

    #[Required]
    public MemoryInteractionContext $interaction;

    public Journey $journey;

    #[Required]
    public Person $person;

    public string $updatedAt;
}
