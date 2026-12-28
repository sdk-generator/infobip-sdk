<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemorySummaryUpdatedPayload extends DTO
{
    #[Required]
    public MemoryInteractionContext $interaction;

    public Journey $journey;

    #[Required]
    public Person $person;

    public string $summary;

    public string $updatedAt;
}
