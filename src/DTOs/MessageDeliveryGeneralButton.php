<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\GeneralButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessageDeliveryGeneralButton extends DTO
{
    #[Required]
    public GeneralButtonType $type;

    #[Required, Length(min: 1, max: 8)]
    public string $name;
}
