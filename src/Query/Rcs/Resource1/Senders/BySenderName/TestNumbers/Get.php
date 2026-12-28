<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Rcs\Resource1\Senders\BySenderName\TestNumbers;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;

    public string $sort;
}
