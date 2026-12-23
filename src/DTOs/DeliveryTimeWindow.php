<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class DeliveryTimeWindow extends DTO
{
    public DeliveryTimeWindowDays $days;

    #[Required]
    public DeliveryTime $from;

    #[Required]
    public DeliveryTime $to;
}
