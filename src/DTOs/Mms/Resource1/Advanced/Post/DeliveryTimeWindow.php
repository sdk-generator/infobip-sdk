<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms\Resource1\Advanced\Post;

use \InfobipSDK\Collections\Mms\Resource1\Advanced\Post\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[RequestOnly, Required]
    public Days $days;

    #[RequestOnly]
    public DeliveryTime $from;

    #[RequestOnly]
    public DeliveryTime $to;
}
