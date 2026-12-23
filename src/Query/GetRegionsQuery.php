<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetRegionsQuery extends QueryParams
{
    #[Required]
    public string $countryCode;
}
