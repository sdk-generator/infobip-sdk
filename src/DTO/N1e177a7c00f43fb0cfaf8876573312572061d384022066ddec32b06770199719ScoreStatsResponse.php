<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStatsResponse extends DTO
{
    #[Required]
    public int $attempts;

    #[Required]
    public int $attemptsRemaining;

    public int $bestScore;

    public int $nextScoreToBeat;

    public int $numberOfParticipants;

    public int $position;

    public int $rank;

    public int $tiedWith;
}
