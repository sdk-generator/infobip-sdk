<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class DeliveryTrackingButton extends DTO
{
    public ButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $name;
}
