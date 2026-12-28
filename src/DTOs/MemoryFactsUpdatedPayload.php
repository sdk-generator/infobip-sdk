<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FactPayloadArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemoryFactsUpdatedPayload extends DTO
{
    #[Required]
    public FactPayloadArray $facts;

    #[Required]
    public MemoryInteractionContext $interaction;

    public Journey $journey;

    #[Required]
    public Person $person;

    public string $updatedAt;
}
