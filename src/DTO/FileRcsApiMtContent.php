<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\FreeFormRcsApiMtContentType;
use \SDKRuntime\Models\DTO;

final class FileRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    public Resource $file;

    public Resource $thumbnail;
}
