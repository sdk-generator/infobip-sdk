<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow16Days;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow16 extends DTO
{
    #[Required]
    public DeliveryTimeWindow16Days $days;

    public DeliveryTime2 $from;

    public DeliveryTime2 $to;
}
