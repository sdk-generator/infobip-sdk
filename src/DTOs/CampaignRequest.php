<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CampaignRequest extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $adAccountId;

    public int $dailyBudget;

    public int $lifetimeBudget;

    #[Required, Length(min: 1)]
    public string $name;

    #[Required, Length(min: 1, max: 100)]
    public string $pageId;
}
