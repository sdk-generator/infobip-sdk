<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\BatchTagEntry\Query;
use \SDKRuntime\Models\DTO;

final class BatchTagEntry extends DTO
{
    public Query $query;
}
