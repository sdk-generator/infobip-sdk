<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Peopleevents\Resource2\Definitions;

use \InfobipSDK\Collections\Peopleevents\Resource2\Definitions\Get\Query\Category;
use \InfobipSDK\Enums\{DefinitionOrderDirection, DefinitionOrderField};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Category $category;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $limit;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $offset;

    public DefinitionOrderField $orderField;

    public DefinitionOrderDirection $orderType;

    public string $searchText;
}
