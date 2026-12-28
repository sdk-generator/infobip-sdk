<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IdentityInfo extends DTO
{
    #[Required]
    public bool $acknowledged;

    #[Required]
    public string $createdAt;

    #[Required]
    public string $hash;
}
