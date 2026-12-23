<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextContent3 extends DTO
{
    public bool $previewUrl;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;
}
