<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\Templates\Post;

use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Attachment extends DTO
{
    public string $contentType;

    public string $fileName;

    #[Required]
    public string $id;

    #[ResponseOnly]
    public int $size;

    public string $url;
}
