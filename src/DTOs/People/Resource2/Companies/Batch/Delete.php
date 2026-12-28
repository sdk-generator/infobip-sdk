<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch;

use \InfobipSDK\Collections\People\Resource2\Companies\Batch\Delete\BatchDeleteEntryArray;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public BatchDeleteEntryArray $companies;
}
