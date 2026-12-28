<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Catalogs\Resource1\Catalogs;

use \InfobipSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Integers $ids;

    public string $name;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $type;
}
