<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\DefaultMessageOptions;

use \InfobipSDK\Collections\DefaultMessageOptions\DeliveryTimeWindow\Days;
use \InfobipSDK\DTOs\DeliveryTime;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[Required]
    public Days $days;

    public DeliveryTime $from;

    public DeliveryTime $to;
}
