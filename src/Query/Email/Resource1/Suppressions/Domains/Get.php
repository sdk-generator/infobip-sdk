<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Suppressions\Domains;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1)]
    public int $size;
}
