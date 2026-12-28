<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\Jobs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $jobName;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;
}
