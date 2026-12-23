<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteOrderRequest extends DTO
{
    #[Required, Format('int32'), Range(min: 1)]
    public int $order;
}
