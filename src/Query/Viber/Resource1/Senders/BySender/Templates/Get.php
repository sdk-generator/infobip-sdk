<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Viber\Resource1\Senders\BySender\Templates;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $orderBy;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;
}
