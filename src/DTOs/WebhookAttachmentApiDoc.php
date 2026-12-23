<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DocumentType;
use \SDKRuntime\Models\DTO;

final class WebhookAttachmentApiDoc extends DTO
{
    public string $documentId;

    public DocumentType $documentType;
}
