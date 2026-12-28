<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Delete;

use \InfobipSDK\DTOs\People\Resource2\Persons\Batch\Delete\BatchDeleteEntry\Query;
use \SDKRuntime\Models\DTO;

final class BatchDeleteEntry extends DTO
{
    public Query $query;
}
