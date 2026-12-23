<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MessagePrice extends DTO
{
    public string $currency;

    public float $pricePerMessage;
}
