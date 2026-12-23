<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeaderboardEntry extends DTO
{
    #[Required]
    public string $date;

    public string $name;

    #[Required]
    public int $score;

    #[Required]
    public string $userId;
}
