<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AccountBalance extends DTO
{
    public float $balance;

    public string $currency;
}
