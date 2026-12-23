<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\IntegerMap;
use \SDKRuntime\Models\DTO;

final class N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6BalanceInfoResponse extends DTO
{
    public float $allowedMinus;

    public float $balance;

    public N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6SimpleCurrencyInfo $currency;

    public IntegerMap $freeMessages;

    public float $monthlyBalance;

    public float $monthlyLimit;
}
