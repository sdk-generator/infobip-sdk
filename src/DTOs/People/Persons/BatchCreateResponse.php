<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\People\Persons\BatchCreateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchCreateResponse extends DTO
{
    public BatchCreateResultArray $results;
}
