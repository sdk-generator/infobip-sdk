<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\RcsEventOptions\DeliveryTimeWindow;
use \SDKRuntime\Models\DTO;

final class RcsEventOptions extends DTO
{
    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;
}
