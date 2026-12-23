<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719LeaderboardEntry extends DTO
{
    #[Required]
    public string $date;

    public string $name;

    #[Required]
    public int $score;

    #[Required]
    public string $userId;
}
