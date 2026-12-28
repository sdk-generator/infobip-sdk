<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundMessageBase;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    #[RequestOnly]
    public string $currency;

    #[RequestOnly]
    public float $pricePerMessage;
}
