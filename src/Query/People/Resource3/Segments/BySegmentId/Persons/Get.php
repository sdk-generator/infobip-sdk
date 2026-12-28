<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource3\Segments\BySegmentId\Persons;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;

    #[Range(min: 1, max: 1000)]
    public int $size;

    public Strings $sort;
}
