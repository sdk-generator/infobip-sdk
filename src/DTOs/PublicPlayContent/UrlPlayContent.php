<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PublicPlayContent;

use \InfobipSDK\Enums\PublicPlayContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UrlPlayContent extends DTO
{
    public PublicPlayContentType $type;

    #[Required]
    public string $fileUrl;
}
