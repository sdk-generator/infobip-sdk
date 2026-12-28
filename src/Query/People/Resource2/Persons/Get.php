<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\Persons;

use \InfobipSDK\Enums\People\Resource2\Companies\Persons\Patch\PersonUniqueFieldType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $filter;

    public string $identifier;

    public bool $includeTotalCount;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    public string $sender;

    public PersonUniqueFieldType $type;
}
