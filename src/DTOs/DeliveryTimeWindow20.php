<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow20Days;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow20 extends DTO
{
    #[Required, Items(min: 1)]
    public DeliveryTimeWindow20Days $days;

    public DeliveryTime2 $from;

    public DeliveryTime2 $to;
}
