<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Numbers\Resource1\Numbers;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    public string $number;

    #[Format('int32')]
    public int $page;
}
