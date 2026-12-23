<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"days":{"uniqueItems":true}}}')]
final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTimeWindow extends DTO
{
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTimeWindowDays $days;

    #[Required]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTime $from;

    #[Required]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTime $to;
}
