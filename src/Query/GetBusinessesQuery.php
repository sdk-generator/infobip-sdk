<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\GetBusinessesQueryStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetBusinessesQuery extends QueryParams
{
    public string $businessName;

    #[Format('int32')]
    public int $page;

    public string $registeredFrom;

    public string $registeredTo;

    #[Format('int32')]
    public int $size;

    public GetBusinessesQueryStatus $status;
}
