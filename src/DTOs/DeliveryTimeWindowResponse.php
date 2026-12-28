<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindowResponse\Days;
use \InfobipSDK\Enums\DeliveryTimeZoneResponse;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindowResponse extends DTO
{
    #[Required]
    public Days $days;

    #[Required]
    public DeliveryTimeZoneResponse $deliveryTimeZone;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
