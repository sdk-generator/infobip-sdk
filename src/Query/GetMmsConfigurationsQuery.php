<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetMmsConfigurationsQuery extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    #[Format('int32'), Range(min: 0)]
    public int $page;
}
