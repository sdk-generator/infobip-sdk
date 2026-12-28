<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PriceInfo extends DTO
{
    public string $currency;

    public float $pricePerMessage;
}
