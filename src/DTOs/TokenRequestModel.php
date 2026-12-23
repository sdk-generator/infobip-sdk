<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TokenRequestModel extends DTO
{
    public string $displayName;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$')]
    public string $identity;

    public int $timeToLive;
}
