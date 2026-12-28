<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\DTOs\People\Companies\BatchDeleteEntry\Query;
use \SDKRuntime\Models\DTO;

final class BatchDeleteEntry extends DTO
{
    public Query $query;
}
