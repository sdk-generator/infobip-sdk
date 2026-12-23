<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class VocalizeGetScoreStatsQuery extends QueryParams
{
    #[Required]
    public string $campaignId;

    #[Required, Length(min: 1)]
    public string $userId;
}
