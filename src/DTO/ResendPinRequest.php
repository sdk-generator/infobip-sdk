<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ResendPinRequest extends DTO
{
    #[RequestOnly]
    public StringMap $placeholders;

    #[RequestOnly]
    public bool $trackDelivery;
}
