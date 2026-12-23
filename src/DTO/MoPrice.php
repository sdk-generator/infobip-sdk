<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MoPrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;
}
