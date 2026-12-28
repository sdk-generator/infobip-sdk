<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Documents\Post;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadDocumentApiDoc extends DTO
{
    #[Required]
    public string|UploadedFileInterface $document;
}
