<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMoEventPaymentTotal extends DTO
{
    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency $currency;

    public string $description;

    public float $value;
}
