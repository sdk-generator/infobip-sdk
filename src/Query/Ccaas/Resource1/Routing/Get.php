<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Routing;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $enabled;

    public Strings $ruleIds;
}
