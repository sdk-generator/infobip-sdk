<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextContent2 extends DTO
{
    public ButtonWithAction $button;

    #[Required, Length(min: 1, max: 1000)]
    public string $text;
}
