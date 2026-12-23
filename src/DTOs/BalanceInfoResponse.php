<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IntegerMap;
use \SDKRuntime\Models\DTO;

final class BalanceInfoResponse extends DTO
{
    public float $allowedMinus;

    public float $balance;

    public SimpleCurrencyInfo $currency;

    public IntegerMap $freeMessages;

    public float $monthlyBalance;

    public float $monthlyLimit;
}
