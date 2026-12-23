<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetCampaignResponse extends DTO
{
    public string $adAccountId;

    public int $dailyBudget;

    public string $endTime;

    public string $id;

    public int $lifetimeBudget;

    public string $name;

    public string $pageId;

    public string $startTime;
}
