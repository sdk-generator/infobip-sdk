<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ByUniqueRequestParametersArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MatchRequest extends DTO
{
    #[Required, Length(min: 1, max: 1000)]
    public ByUniqueRequestParametersArray $identities;
}
