<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\Collections\People\Companies\BatchUpdateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse extends DTO
{
    public BatchUpdateResultArray $results;
}
