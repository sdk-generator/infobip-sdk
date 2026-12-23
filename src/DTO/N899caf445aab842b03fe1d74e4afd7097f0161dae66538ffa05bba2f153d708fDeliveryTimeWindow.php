<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTimeWindowDays $days;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTime $from;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTime $to;
}
