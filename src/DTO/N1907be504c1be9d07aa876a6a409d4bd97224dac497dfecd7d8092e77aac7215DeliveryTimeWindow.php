<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTimeWindowDays $days;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTime $from;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTime $to;
}
