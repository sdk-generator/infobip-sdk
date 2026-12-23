<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RcsMoTrafficType;
use \SDKRuntime\Models\DTO;

final class RcsMoMessagePrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;

    public RcsMoTrafficType $trafficType;
}
