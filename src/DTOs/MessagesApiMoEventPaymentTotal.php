<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventPaymentCurrency;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentTotal extends DTO
{
    public MessagesApiMoEventPaymentCurrency $currency;

    public string $description;

    public float $value;
}
