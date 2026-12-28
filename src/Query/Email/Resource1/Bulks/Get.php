<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Bulks;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $bulkId;
}
