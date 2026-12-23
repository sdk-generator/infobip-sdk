<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow2Days;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow2 extends DTO
{
    #[Required]
    public DeliveryTimeWindow2Days $days;

    public DeliveryTime2 $from;

    public DeliveryTime2 $to;
}
