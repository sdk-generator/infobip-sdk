<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow22Days;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow22 extends DTO
{
    #[RequestOnly, Required]
    public DeliveryTimeWindow22Days $days;

    #[RequestOnly]
    public DeliveryTime4 $from;

    #[RequestOnly]
    public DeliveryTime4 $to;
}
