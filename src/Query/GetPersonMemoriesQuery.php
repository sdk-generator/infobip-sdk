<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{InteractionMemorySortField, SortDirection};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetPersonMemoriesQuery extends QueryParams
{
    public SortDirection $direction;

    public InteractionMemorySortField $orderBy;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $size;
}
