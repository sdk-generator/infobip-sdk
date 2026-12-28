<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch;

use \InfobipSDK\Collections\People\Resource2\Persons\Batch\Patch\BatchUpdateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse extends DTO
{
    public BatchUpdateResultArray $results;
}
