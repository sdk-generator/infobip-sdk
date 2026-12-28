<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KnowledgeBase\Resource1\ContentTree\Nodes\Categories;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $expandedToNodeId;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $size;

    public string $sort;
}
