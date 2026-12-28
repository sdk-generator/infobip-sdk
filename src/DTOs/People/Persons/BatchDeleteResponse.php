<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\People\Persons\BatchDeleteResultArray;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResponse extends DTO
{
    public BatchDeleteResultArray $results;
}
