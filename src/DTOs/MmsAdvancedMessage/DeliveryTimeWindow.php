<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MmsAdvancedMessage;

use \InfobipSDK\Collections\MmsAdvancedMessage\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[RequestOnly, Required]
    public Days $days;

    #[RequestOnly]
    public DeliveryTime $from;

    #[RequestOnly]
    public DeliveryTime $to;
}
