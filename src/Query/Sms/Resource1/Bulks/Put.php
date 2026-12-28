<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Sms\Resource1\Bulks;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Put extends QueryParams
{
    #[Required]
    public string $bulkId;
}
