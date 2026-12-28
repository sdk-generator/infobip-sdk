<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KnowledgeBase\Resource1\Articles;

use \InfobipSDK\Enums\WorkflowStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $searchExp;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $size;

    public string $sort;

    public WorkflowStatus $status;

    public string $tag;
}
