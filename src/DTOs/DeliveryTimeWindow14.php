<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow14Days;
use \SDKRuntime\Attributes\{Items, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow14 extends DTO
{
    #[RequestOnly, Required, Items(min: 1)]
    public DeliveryTimeWindow14Days $days;

    #[RequestOnly]
    public DeliveryTimeFrom $from;

    #[RequestOnly]
    public DeliveryTimeTo $to;
}
