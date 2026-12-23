<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\PersonUniqueFieldType2;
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

    public PersonUniqueFieldType2 $type;
}
