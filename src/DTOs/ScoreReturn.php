<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Vocalize\Resource2\Scores\Put\Channel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ScoreReturn extends DTO
{
    public int $attempts;

    #[Required]
    public string $audioUrl;

    #[Required]
    public int $bestScore;

    #[Required]
    public string $campaignId;

    public Channel $channel;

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
