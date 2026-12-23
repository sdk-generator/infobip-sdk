<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetRcsTestNumbersQuery extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;

    public string $sort;
}
