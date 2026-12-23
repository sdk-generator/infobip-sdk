<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Price4 extends DTO
{
    #[RequestOnly]
    public string $currency;

    #[RequestOnly]
    public float $pricePerMessage;
}
