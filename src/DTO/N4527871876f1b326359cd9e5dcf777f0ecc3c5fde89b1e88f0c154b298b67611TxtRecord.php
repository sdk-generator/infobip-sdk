<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TxtRecord extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    public string $fqdn;

    #[ResponseOnly]
    public string $updatedAt;

    public string $value;
}
