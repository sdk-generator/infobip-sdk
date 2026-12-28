<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InThreadAuthenticationStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InThreadAuthenticationReply extends DTO
{
    public string $businessScopedPasskeyHash;

    #[Required]
    public InThreadAuthenticationStatus $status;
}
