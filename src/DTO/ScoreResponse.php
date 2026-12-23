<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ScoreResponse extends DTO
{
    #[Required]
    public ScoreReturn $score;

    #[Required]
    public ScoreStats $stats;
}
