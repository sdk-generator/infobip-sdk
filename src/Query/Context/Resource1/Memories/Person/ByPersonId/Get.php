<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Context\Resource1\Memories\Person\ByPersonId;

use \InfobipSDK\Enums\{ContextDirection, InteractionMemorySortField};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ContextDirection $direction;

    public InteractionMemorySortField $orderBy;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $size;
}
