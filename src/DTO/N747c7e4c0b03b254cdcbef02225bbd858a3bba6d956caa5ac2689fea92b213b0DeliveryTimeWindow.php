<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryTimeWindowDays $days;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryTime $from;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryTime $to;
}
