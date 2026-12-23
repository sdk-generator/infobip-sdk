<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BackgroundFileMetadataApiModel extends DTO
{
    #[Required]
    public string $fileId;

    #[Required]
    public string $fileName;

    public int $fileSize;

    #[Required]
    public string $fileUrl;
}
