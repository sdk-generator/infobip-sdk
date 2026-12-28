<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Numbers\Resource2\Numbers\ByNumberKey\Sms;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $page;
}
