<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\BatchDeleteEntry2\Query;
use \SDKRuntime\Models\DTO;

final class BatchDeleteEntry2 extends DTO
{
    public Query $query;
}
