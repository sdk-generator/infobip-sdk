<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetASinglePersonOrAListOfPeopleQuery extends QueryParams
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

    public N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType $type;
}
