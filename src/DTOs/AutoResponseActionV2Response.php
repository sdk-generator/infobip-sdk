<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AutoResponseActionV2Response extends DTO
{
    public DeliveryTimeWindowResponse $deliveryTimeWindow;

    #[Required]
    public string $message;

    public string $sender;
}
