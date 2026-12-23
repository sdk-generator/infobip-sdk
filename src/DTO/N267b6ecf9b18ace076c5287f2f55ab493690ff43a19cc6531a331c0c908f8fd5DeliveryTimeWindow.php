<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryTimeWindowDays $days;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryTime $from;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryTime $to;
}
