<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RcsMoEventMessagePrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;

    public string $trafficType;
}
