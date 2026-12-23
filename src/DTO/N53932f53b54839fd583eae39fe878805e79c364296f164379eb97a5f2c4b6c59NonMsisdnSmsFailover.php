<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59NonMsisdnSmsFailoverDestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59NonMsisdnSmsFailover extends DTO
{
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59NonMsisdnSmsFailoverDestinationMatching $destinationMatching;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ValidityPeriod $validityPeriod;
}
