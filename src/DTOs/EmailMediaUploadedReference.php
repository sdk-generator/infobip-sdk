<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class EmailMediaUploadedReference extends DTO
{
    #[Required]
    public string $type;

    #[RequestOnly, Required]
    public string $contentId;
}
