<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class NcLogPrice extends DTO
{
    #[ResponseOnly]
    public string $currency;

    #[ResponseOnly]
    public float $pricePerLookup;
}
