<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Price7 extends DTO
{
    public string $currency;

    public float $pricePerSecond;
}
