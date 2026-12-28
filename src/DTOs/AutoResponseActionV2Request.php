<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Sms\Get\DeliveryTimeWindow;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AutoResponseActionV2Request extends DTO
{
    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Length(min: 0, max: 1080)]
    public string $message;

    public string $sender;
}
