<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponseScores;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponse extends DTO
{
    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719PagingInfo $paging;

    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardResponseScores $scores;
}
