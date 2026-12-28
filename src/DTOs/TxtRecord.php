<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class TxtRecord extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    public string $fqdn;

    #[ResponseOnly]
    public string $updatedAt;

    public string $value;
}
