<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RichContentFreeFormBusinessFormButton extends DTO
{
    public RichContentFreeFormButtonType $type;

    #[Length(min: 1)]
    public string $businessFormKey;

    #[Length(min: 1, max: 8)]
    public string $name;
}
