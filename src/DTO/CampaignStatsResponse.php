<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CampaignStatsResponse extends DTO
{
    public float $averageScore;

    public float $highestScore;

    public float $lowestScore;

    public int $numberOfAttempts;

    public int $numberOfParticipants;
}
