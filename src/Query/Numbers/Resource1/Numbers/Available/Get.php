<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Numbers\Resource1\Numbers\Available;

use \InfobipSDK\Collections\Numbers\Resource1\Numbers\Available\Get\Query\Capabilities;
use \SDKRuntime\Attributes\{Format, Length, Pattern, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Format('int32'), Range(min: 100, max: 99999)]
    public int $lata;

    #[Format('int32'), Range(min: 1)]
    public int $limit;

    #[Format('int32'), Range(min: 200, max: 999)]
    public int $npa;

    public string $number;

    #[Format('int32'), Range(min: 200, max: 999)]
    public int $nxx;

    #[Length(min: 3, max: 10)]
    public string $rateCenter;

    #[Length(min: 2, max: 2)]
    public string $state;
}
