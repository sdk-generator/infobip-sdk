<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberRegistration\Resource1\NumberPools;

use \InfobipSDK\Enums\NumberPoolAvailability;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public NumberPoolAvailability $availability;

    #[Format('int32')]
    public int $page;

    public string $registrarRecordId;

    #[Format('int32')]
    public int $size;
}
