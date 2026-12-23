<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsMoTrafficType;
use \SDKRuntime\Models\DTO;

final class RcsMoMessagePrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;

    public RcsMoTrafficType $trafficType;
}
