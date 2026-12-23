<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfUploadDocumentApiDoc extends DTO
{
    #[Required]
    public string|UploadedFileInterface $document;
}
