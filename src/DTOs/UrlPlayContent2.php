<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PublicPlayContentType;
use \SDKRuntime\Models\DTO;

final class UrlPlayContent2 extends DTO
{
    public PublicPlayContentType $type;

    public string $fileUrl;
}
