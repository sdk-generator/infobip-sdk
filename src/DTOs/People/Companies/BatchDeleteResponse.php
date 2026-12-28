<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Companies;

use \InfobipSDK\Collections\People\Companies\BatchDeleteResultArray;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResponse extends DTO
{
    public BatchDeleteResultArray $results;
}
