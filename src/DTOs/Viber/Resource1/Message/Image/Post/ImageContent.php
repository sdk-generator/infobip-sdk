<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Message\Image\Post;

use \InfobipSDK\DTOs\ButtonWithAction;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ImageContent extends DTO
{
    public ButtonWithAction $button;

    #[Required, Pattern(''), Length(min: 1)]
    public string $mediaUrl;

    #[Length(min: 1, max: 1000)]
    public string $text;
}
