<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Resources\Resource1\Resources;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1)]
    public int $size;
}
