<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DocumentUploadMetadata extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public int $contentLength;

    #[Required]
    public string $contentType;

    #[Required]
    public string $documentId;

    #[Required]
    public string $documentName;

    public string $entityId;
}
