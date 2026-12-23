<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EmailToDestination extends DTO
{
    #[Required]
    public string $destination;

    #[Length(min: 0, max: 200)]
    public string $messageId;

    public string $placeholders;
}
