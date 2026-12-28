<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageFreeFormButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormBusinessFormButton extends DTO
{
    public TextAndImageFreeFormButtonType $type;

    #[Required, Length(min: 1)]
    public string $businessFormKey;

    #[Required, Length(min: 1, max: 14)]
    public string $name;
}
