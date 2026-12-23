<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class PageSizeQueryfc0935a2 extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 20, max: 100)]
    public int $size;
}
