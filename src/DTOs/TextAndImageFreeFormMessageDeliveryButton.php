<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageFreeFormButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormMessageDeliveryButton extends DTO
{
    public TextAndImageFreeFormButtonType $type;

    #[Required, Length(min: 1, max: 14)]
    public string $name;
}
