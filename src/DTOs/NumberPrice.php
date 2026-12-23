<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberPrice extends DTO
{
    public string $currency;

    public float $initialMonthPrice;

    public float $pricePerMonth;

    public float $setupPrice;
}
