<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow11Days;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow11 extends DTO
{
    #[Required, Items(min: 1)]
    public DeliveryTimeWindow11Days $days;

    public DeliveryTime2 $from;

    public DeliveryTime2 $to;
}
