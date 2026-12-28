<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $jobName;

    public Strings $phoneNumbers;
}
