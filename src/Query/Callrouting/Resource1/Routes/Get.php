<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Callrouting\Resource1\Routes;

use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Length(max: 255)]
    public string $nameContains;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;
}
