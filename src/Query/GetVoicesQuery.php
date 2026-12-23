<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetVoicesQuery extends QueryParams
{
    public bool $includeNeural;
}
