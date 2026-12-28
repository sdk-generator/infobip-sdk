<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\Collections\People\Companies\BatchDeleteEntryArray;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest extends DTO
{
    public BatchDeleteEntryArray $companies;
}
