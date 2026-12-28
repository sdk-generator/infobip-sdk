<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Files;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
