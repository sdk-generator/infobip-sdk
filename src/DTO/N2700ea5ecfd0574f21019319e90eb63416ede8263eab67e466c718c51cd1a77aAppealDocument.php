<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\DocumentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAppealDocument extends DTO
{
    #[Required]
    public string $documentId;

    public DocumentType $documentType;
}
