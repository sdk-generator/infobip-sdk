<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractionContext extends DTO
{
    #[Required]
    public string $interactionId;
}
