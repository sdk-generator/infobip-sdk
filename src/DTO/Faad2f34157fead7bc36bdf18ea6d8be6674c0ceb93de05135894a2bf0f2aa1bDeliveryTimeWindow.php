<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTimeWindow extends DTO
{
    #[RequestOnly, Required]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTimeWindowDays $days;

    #[RequestOnly]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTime $from;

    #[RequestOnly]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTime $to;
}
