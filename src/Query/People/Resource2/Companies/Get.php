<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\Companies;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $domain;

    public string $externalId;

    public string $filter;

    public int $id;

    public bool $includeTotalCount;

    #[Format('int32')]
    public int $limit;

    public string $name;

    public string $orderBy;

    #[Format('int32')]
    public int $page;
}
