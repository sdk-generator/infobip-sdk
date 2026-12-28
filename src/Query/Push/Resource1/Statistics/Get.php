<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Push\Resource1\Statistics;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $bulkId;
}
