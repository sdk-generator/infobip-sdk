<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDocumentUploadMetadata extends DTO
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
