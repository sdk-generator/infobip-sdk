<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch;

use \InfobipSDK\Collections\People\Resource2\Companies\Batch\Patch\BatchUpdateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse extends DTO
{
    public BatchUpdateResultArray $results;
}
