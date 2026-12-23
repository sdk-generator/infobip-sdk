<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetMultipleHoldConfigsQuery extends QueryParams
{
    #[Format('int32')]
    public int $pageNumber;

    #[Format('int32')]
    public int $pageSize;

    public string $sortBy;

    public string $sortDirection;
}
