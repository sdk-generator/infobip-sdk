<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Context\Resource1\Facts;

use \InfobipSDK\Enums\{ContextDirection, FactSortField};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ContextDirection $direction;

    public FactSortField $orderBy;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;
}
