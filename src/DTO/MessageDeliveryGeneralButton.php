<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessageDeliveryGeneralButton extends DTO
{
    #[Required]
    public RichContentFreeFormButtonType $type;

    #[Length(min: 1, max: 8)]
    public string $name;
}
