<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Ab7498b77a5058e37557279988a806092938b5b30ecbfd39229d94cbcf4bdc07IdentityConfirmation extends DTO
{
    #[Required, Length(min: 1)]
    public string $hash;
}
