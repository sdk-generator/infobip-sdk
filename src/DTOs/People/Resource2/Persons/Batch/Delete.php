<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch;

use \InfobipSDK\Collections\BatchDeleteRequest2People;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public BatchDeleteRequest2People $people;
}
