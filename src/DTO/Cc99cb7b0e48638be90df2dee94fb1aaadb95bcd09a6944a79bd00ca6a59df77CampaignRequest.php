<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77CampaignRequest extends DTO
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
