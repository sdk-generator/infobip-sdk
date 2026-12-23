<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchUpdateResponse2Results;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse2 extends DTO
{
    public BatchUpdateResponse2Results $results;
}
