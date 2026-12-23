<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Images\Upload\ByType;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
