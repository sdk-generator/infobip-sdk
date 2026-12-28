<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsOrderExpiration extends DTO
{
    #[Required, Length(min: 0, max: 120)]
    public string $description;

    #[Required, Range(min: 360)]
    public int $expirationSeconds;
}
