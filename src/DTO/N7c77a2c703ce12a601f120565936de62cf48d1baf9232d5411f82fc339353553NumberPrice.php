<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberPrice extends DTO
{
    public string $currency;

    public float $initialMonthPrice;

    public float $pricePerMonth;

    public float $setupPrice;
}
