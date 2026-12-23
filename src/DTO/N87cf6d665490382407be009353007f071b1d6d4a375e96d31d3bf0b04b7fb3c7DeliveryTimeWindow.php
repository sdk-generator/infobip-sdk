<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7DeliveryTimeWindow extends DTO
{
    #[RequestOnly, Required, Items(min: 1)]
    public N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7DeliveryTimeWindowDays $days;

    #[RequestOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630DeliveryTimeFrom $from;

    #[RequestOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630DeliveryTimeTo $to;
}
