<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Price extends DTO
{
    #[RequestOnly]
    public string $currency;

    #[RequestOnly]
    public float $pricePerMessage;
}
