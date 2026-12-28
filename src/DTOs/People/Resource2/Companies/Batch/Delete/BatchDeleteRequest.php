<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete;

use \InfobipSDK\Collections\People\Resource2\Companies\Batch\Delete\BatchDeleteEntryArray;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest extends DTO
{
    public BatchDeleteEntryArray $companies;
}
