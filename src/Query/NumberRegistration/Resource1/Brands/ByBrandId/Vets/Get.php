<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberRegistration\Resource1\Brands\ByBrandId\Vets;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;

    public Strings $sort;
}
