<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KnowledgeBase\Resource1\Attachments;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
