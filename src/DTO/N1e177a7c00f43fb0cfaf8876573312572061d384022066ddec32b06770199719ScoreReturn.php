<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719Channel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719ScoreReturn extends DTO
{
    public int $attempts;

    #[Required]
    public string $audioUrl;

    #[Required]
    public int $bestScore;

    #[Required]
    public string $campaignId;

    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719Channel $channel;

    public string $dateModified;

    #[Required]
    public int $finalScore;

    public float $keywordScore;

    #[Required]
    public string $languageCode;

    public string $name;

    public float $shapeScore;

    public string $transcribedAudio;

    #[Required]
    public string $userId;
}
