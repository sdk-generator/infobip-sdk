<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Voice\Resource2\HoldConfigsPerQueue;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $pageNumber;

    #[Format('int32')]
    public int $pageSize;

    public string $sortBy;

    public string $sortDirection;
}
