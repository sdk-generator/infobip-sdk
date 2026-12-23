<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PublicPlayContentType;
use \SDKRuntime\Models\DTO;

final class FilePlayContent2 extends DTO
{
    public PublicPlayContentType $type;

    public string $fileId;
}
