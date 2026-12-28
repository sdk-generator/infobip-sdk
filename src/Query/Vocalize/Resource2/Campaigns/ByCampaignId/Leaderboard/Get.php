<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Vocalize\Resource2\Campaigns\ByCampaignId\Leaderboard;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $day;

    public string $fromTime;

    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $size;

    public string $toTime;
}
