<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\Collections\People\Companies\BatchCreateResultArray;
use \SDKRuntime\Models\DTO;

final class BatchCreateResponse extends DTO
{
    public BatchCreateResultArray $results;
}
