<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessageDeliveryTextAndImageButton extends DTO
{
    #[Required]
    public TextAndImageButtonType $type;

    #[Required, Length(min: 1, max: 14)]
    public string $name;
}
