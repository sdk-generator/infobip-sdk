<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AdvancedTtsApiMessage;

use \InfobipSDK\Collections\AdvancedTtsApiMessage\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[Required, Length(min: 1)]
    public Days $days;

    #[Required]
    public DeliveryTime $from;

    #[Required]
    public DeliveryTime $to;
}
