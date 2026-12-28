<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventPaymentItem extends DTO
{
    public float $amount;

    public string $catalogId;

    public string $name;

    public string $retailerId;
}
