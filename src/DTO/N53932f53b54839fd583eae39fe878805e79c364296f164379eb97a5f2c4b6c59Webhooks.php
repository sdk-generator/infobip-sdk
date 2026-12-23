<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Webhooks extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageDeliveryReporting $delivery;
}
