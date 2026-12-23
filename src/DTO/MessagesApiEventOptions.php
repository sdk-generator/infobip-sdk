<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MessagesApiEventOptions extends DTO
{
    public DeliveryTimeWindow15 $deliveryTimeWindow;

    public Platform $platform;

    public ValidityPeriod3 $validityPeriod;
}
