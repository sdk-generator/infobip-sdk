<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageFreeFormButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormBusinessFormButton extends DTO
{
    public TextAndImageFreeFormButtonType $type;

    #[Length(min: 1)]
    public string $businessFormKey;

    #[Length(min: 1, max: 14)]
    public string $name;
}
