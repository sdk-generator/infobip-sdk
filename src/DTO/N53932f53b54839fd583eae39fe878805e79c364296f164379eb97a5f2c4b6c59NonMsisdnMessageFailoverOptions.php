<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59NonMsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryTimeWindow $deliveryTimeWindow;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Platform $platform;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59NonMsisdnSmsFailover $smsFailover;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ValidityPeriod $validityPeriod;
}
