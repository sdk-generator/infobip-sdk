<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \InfobipSDK\Collections\Sms\Resource2\Binary\Advanced\Post\DeliveryTimeWindow\Days;
use \InfobipSDK\DTOs\{DeliveryTimeFrom, DeliveryTimeTo};
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[RequestOnly, Required, Length(min: 1)]
    public Days $days;

    #[RequestOnly]
    public DeliveryTimeFrom $from;

    #[RequestOnly]
    public DeliveryTimeTo $to;
}
