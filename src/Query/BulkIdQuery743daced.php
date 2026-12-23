<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class BulkIdQuery743daced extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $bulkId;
}
