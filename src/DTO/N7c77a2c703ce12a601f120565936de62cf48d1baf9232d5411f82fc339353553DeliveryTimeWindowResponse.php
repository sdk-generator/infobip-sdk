<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553DeliveryTimeWindowResponseDays;
use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553DeliveryTimeZoneResponse;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553DeliveryTimeWindowResponse extends DTO
{
    #[Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553DeliveryTimeWindowResponseDays $days;

    #[Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553DeliveryTimeZoneResponse $deliveryTimeZone;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
