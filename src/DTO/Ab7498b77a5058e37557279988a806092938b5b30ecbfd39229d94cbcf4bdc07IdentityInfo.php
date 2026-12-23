<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityInfo extends DTO
{
    #[Required]
    public bool $acknowledged;

    #[Required]
    public string $createdAt;

    #[Required]
    public string $hash;
}
