<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow13Days;
use \InfobipSDK\Enums\DeliveryTimeZone;
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class DeliveryTimeWindow13 extends DTO
{
    #[Required, Items(min: 1, max: 7)]
    public DeliveryTimeWindow13Days $days;

    public DeliveryTimeZone $deliveryTimeZone;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
