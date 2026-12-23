<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\ListEventDefinitionsQueryCategory;
use \InfobipSDK\Enums\{
    Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864DefinitionOrderDirection,
    Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864DefinitionOrderField
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ListEventDefinitionsQuery extends QueryParams
{
    public ListEventDefinitionsQueryCategory $category;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $limit;

    #[Format('int32'), Range(min: 0, max: 2147483647)]
    public int $offset;

    public Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864DefinitionOrderField $orderField;

    public Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864DefinitionOrderDirection $orderType;

    public string $searchText;
}
