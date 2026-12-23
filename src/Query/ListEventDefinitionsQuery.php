<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\ListEventDefinitionsQueryCategory;
use \InfobipSDK\Enums\{DefinitionOrderDirection, DefinitionOrderField};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ListEventDefinitionsQuery extends QueryParams
{
    public ListEventDefinitionsQueryCategory $category;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $limit;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $offset;

    public DefinitionOrderField $orderField;

    public DefinitionOrderDirection $orderType;

    public string $searchText;
}
