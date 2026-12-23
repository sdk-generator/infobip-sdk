<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMediaBinaryAttachment extends DTO
{
    #[Required]
    public string $type;

    public string $content;

    public string $contentType;

    public string $fileName;

    public string $password;
}
