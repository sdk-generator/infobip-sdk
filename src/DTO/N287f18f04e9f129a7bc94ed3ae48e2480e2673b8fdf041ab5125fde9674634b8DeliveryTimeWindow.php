<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTimeWindowDays $days;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTime $from;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTime $to;
}
