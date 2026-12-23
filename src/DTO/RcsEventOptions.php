<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RcsEventOptions extends DTO
{
    public DeliveryTimeWindow19 $deliveryTimeWindow;

    public Platform $platform;
}
