<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppealDocumentDocumentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AppealDocument extends DTO
{
    #[Required]
    public string $documentId;

    public AppealDocumentDocumentType $documentType;
}
