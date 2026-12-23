<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class VocalizeGetMyCampaignsQuery extends QueryParams
{
    public bool $activeOnly;

    public bool $hasScores;
}
