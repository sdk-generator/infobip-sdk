<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoAlim\Resource1\Logs\Get\ButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTrackingButton extends DTO
{
    public ButtonType $type;

    #[Required, Length(min: 0, max: 28)]
    public string $name;
}
