<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundMessagePushko;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Identity extends DTO
{
    #[Required]
    public bool $acknowledged;

    #[Required]
    public string $createdAt;

    #[Required, Length(min: 1)]
    public string $hash;
}
