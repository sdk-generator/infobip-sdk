<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Altitude extends DTO
{
    #[Required]
    public float $uncertainty;

    #[Required, Length(min: 1)]
    public string $unit;

    #[Required]
    public float $value;
}
