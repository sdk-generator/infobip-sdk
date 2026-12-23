<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\MatchResponseMatches;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MatchResponse extends DTO
{
    #[Required]
    public MatchResponseMatches $matches;
}
