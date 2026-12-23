<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class VocalizeGetCampaignLeaderboardQuery extends QueryParams
{
    public int $day;

    public string $fromTime;

    #[Range(min: 0)]
    public int $page;

    #[Range(max: 100)]
    public int $size;

    public string $toTime;
}
