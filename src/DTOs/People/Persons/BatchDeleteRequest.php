<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\People\Persons\BatchDeleteEntryArray;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest extends DTO
{
    public BatchDeleteEntryArray $people;
}
