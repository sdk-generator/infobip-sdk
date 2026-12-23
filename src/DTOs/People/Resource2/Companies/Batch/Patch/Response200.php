<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch;

use \InfobipSDK\Collections\BatchUpdateResponse2Results;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public BatchUpdateResponse2Results $results;
}
