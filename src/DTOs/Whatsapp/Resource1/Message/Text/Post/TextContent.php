<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Resource1\Message\Text\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextContent extends DTO
{
    public bool $previewUrl;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;
}
