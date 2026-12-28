<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LeaderboardEntryArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeaderboardResponse extends DTO
{
    #[Required]
    public PagingInfo $paging;

    #[Required]
    public LeaderboardEntryArray $scores;
}
