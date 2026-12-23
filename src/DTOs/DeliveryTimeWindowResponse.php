<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindowResponseDays;
use \InfobipSDK\Enums\DeliveryTimeZoneResponse;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class DeliveryTimeWindowResponse extends DTO
{
    #[Required]
    public DeliveryTimeWindowResponseDays $days;

    #[Required]
    public DeliveryTimeZoneResponse $deliveryTimeZone;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
