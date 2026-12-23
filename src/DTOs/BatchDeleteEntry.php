<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\BatchDeleteEntry\Query;
use \SDKRuntime\Models\DTO;

final class BatchDeleteEntry extends DTO
{
    public Query $query;
}
