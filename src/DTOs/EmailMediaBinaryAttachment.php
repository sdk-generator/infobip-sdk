<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailMediaBinaryAttachment extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $content;

    #[Required]
    public string $contentType;

    #[Required]
    public string $fileName;

    public string $password;
}
