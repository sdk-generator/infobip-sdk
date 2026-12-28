<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\IvrMessage;

use \InfobipSDK\Collections\IvrMessage\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    public Days $days;

    #[Required]
    public DeliveryTime $from;

    #[Required]
    public DeliveryTime $to;
}
