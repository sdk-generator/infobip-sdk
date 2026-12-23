<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUploadDocumentApiDoc extends DTO
{
    public string $applicationId;

    #[Required]
    public string|UploadedFileInterface $document;

    public string $entityId;
}
