<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Templates;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 20)]
    public int $size;
}
