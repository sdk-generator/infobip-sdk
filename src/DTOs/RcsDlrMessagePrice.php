<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsDlrTrafficType;
use \SDKRuntime\Models\DTO;

final class RcsDlrMessagePrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;

    public RcsDlrTrafficType $trafficType;
}
