<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MatchAmgModelArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MatchResponse extends DTO
{
    #[Required]
    public MatchAmgModelArray $matches;
}
