<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreResponse extends DTO
{
    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreReturn $score;

    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreStats $stats;
}
