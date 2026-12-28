<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\CustomAttributes;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeTotalCount;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;
}
