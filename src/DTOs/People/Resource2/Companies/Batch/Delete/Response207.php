<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete;

use \InfobipSDK\Collections\People\Companies\BatchDeleteResultArray;
use \SDKRuntime\Models\DTO;

final class Response207 extends DTO
{
    public BatchDeleteResultArray $results;
}
