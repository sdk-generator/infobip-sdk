<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Sms\Get;

use \InfobipSDK\Collections\Numbers\Resource2\Numbers\ByNumberKey\Sms\Get\DeliveryTimeWindow\Days;
use \InfobipSDK\Enums\DeliveryTimeZone;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[Required, Length(min: 1, max: 7)]
    public Days $days;

    public DeliveryTimeZone $deliveryTimeZone;

    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
