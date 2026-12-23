<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class GetRoutingQuery extends QueryParams
{
    public bool $enabled;

    public Strings $ruleIds;
}
