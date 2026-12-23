<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CampaignStatsResponse extends DTO
{
    public float $averageScore;

    public float $highestScore;

    public float $lowestScore;

    public int $numberOfAttempts;

    public int $numberOfParticipants;
}
