<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FreeFormRcsApiMtContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FileRcsApiMtContent extends DTO
{
    #[Required]
    public FreeFormRcsApiMtContentType $type;

    #[Required]
    public Resource $file;

    public Resource $thumbnail;
}
