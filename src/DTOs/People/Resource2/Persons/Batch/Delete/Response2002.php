<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Delete;

use \InfobipSDK\Collections\BatchDeleteResponse2Results;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public BatchDeleteResponse2Results $results;
}
