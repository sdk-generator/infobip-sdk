<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\People\Persons\BatchUpdateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse extends DTO
{
    public BatchUpdateResultArray $results;
}
