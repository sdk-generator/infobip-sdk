<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\DTOs\People\Persons\BatchDeleteEntry\Query;
use \SDKRuntime\Models\DTO;

final class BatchDeleteEntry extends DTO
{
    public Query $query;
}
