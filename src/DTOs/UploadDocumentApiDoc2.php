<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadDocumentApiDoc2 extends DTO
{
    #[Required]
    public string|UploadedFileInterface $document;
}
