<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Numbers\Resource2\Numbers\ByNumberKey\Mms;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    #[Format('int32'), Range(min: 0)]
    public int $page;
}
