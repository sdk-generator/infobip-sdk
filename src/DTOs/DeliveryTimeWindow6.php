<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryTimeWindow6Days;
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class DeliveryTimeWindow6 extends DTO
{
    #[Required, Items(min: 1)]
    public DeliveryTimeWindow6Days $days;

    #[Required]
    public DeliveryTime3 $from;

    #[Required]
    public DeliveryTime3 $to;
}
