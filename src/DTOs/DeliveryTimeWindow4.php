<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow4Days;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow4 extends DTO
{
    #[Required, Items(min: 1)]
    public DeliveryTimeWindow4Days $days;

    public DeliveryTime2 $from;

    public DeliveryTime2 $to;
}
