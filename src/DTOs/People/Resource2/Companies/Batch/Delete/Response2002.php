<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete;

use \InfobipSDK\Collections\BatchDeleteResponseResults;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public BatchDeleteResponseResults $results;
}
