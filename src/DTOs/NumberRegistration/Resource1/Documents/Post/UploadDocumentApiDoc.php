<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberRegistration\Resource1\Documents\Post;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadDocumentApiDoc extends DTO
{
    public string $applicationId;

    #[Required]
    public string|UploadedFileInterface $document;

    public string $entityId;
}
