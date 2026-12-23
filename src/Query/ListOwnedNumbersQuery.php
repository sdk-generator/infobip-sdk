<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class ListOwnedNumbersQuery extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    public string $number;

    #[Format('int32')]
    public int $page;
}
