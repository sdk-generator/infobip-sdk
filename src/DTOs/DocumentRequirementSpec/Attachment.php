<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\DocumentRequirementSpec;

use \InfobipSDK\Enums\DocumentType;
use \SDKRuntime\Models\DTO;

final class Attachment extends DTO
{
    public string $documentId;

    public DocumentType $documentType;
}
