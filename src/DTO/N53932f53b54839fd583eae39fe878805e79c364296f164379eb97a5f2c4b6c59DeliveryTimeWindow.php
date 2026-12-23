<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTimeWindowDays;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTimeWindow extends DTO
{
    #[Required, Items(min: 1)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTimeWindowDays $days;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTime $from;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTime $to;
}
