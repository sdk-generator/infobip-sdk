<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchDeleteResponse2Results;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResponse2 extends DTO
{
    public BatchDeleteResponse2Results $results;
}
