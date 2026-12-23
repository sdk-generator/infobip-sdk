<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetRcsAvailableProvidersQuery extends QueryParams
{
    public string $countryCode;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $pageSize;

    public string $sortDirection;
}
