<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AutoResponseActionV2Request extends DTO
{
    public DeliveryTimeWindow13 $deliveryTimeWindow;

    #[Required, Length(min: 0, max: 1080)]
    public string $message;

    public string $sender;
}
