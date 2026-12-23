<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2MatchResponseMatches;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2MatchResponse extends DTO
{
    #[Required]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2MatchResponseMatches $matches;
}
