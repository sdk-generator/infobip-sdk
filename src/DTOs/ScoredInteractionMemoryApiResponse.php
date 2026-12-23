<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ScoredInteractionMemoryApiResponse extends DTO
{
    #[Required]
    public InteractionMemoryApiResponse $memory;

    public ?float $score;
}
