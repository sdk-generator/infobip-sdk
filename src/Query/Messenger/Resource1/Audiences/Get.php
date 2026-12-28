<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Messenger\Resource1\Audiences;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $adAccountId;
}
