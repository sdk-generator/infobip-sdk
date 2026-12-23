<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RouteOrderRequest extends DTO
{
    #[Required, Format('int32'), Range(min: 1)]
    public int $order;
}
