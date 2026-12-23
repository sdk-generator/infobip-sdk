<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberPrice extends DTO
{
    public string $currency;

    public float $initialMonthPrice;

    public float $pricePerMonth;

    public float $setupPrice;
}
