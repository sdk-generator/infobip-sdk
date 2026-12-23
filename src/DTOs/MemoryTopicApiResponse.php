<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MemoryTopicApiResponseTopics;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemoryTopicApiResponse extends DTO
{
    #[Required]
    public string $outcome;

    #[Required]
    public string $outcomeReason;

    #[Required]
    public MemoryTopicApiResponseTopics $topics;
}
