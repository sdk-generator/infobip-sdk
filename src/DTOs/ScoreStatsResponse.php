<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ScoreStatsResponse extends DTO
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
