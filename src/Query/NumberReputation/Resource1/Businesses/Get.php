<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberReputation\Resource1\Businesses;

use \InfobipSDK\Collections\NumberReputation\Resource1\Businesses\Get\Query\Status;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $businessName;

    #[Format('int32')]
    public int $page;

    public string $registeredFrom;

    public string $registeredTo;

    #[Format('int32')]
    public int $size;

    public Status $status;
}
