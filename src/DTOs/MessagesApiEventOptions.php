<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post\{DeliveryTimeWindow, ValidityPeriod};
use \SDKRuntime\Models\DTO;

final class MessagesApiEventOptions extends DTO
{
    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public ValidityPeriod $validityPeriod;
}
