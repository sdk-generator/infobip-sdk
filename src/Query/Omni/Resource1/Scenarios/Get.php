<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Omni\Resource1\Scenarios;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $isDefault;

    #[Format('int32'), Range(min: 0)]
    public int $limit;

    #[Format('int32'), Range(min: 0)]
    public int $page;
}
