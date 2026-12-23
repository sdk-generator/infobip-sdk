<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PaymentCurrency;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentTotal extends DTO
{
    public PaymentCurrency $currency;

    public string $description;

    public float $value;
}
