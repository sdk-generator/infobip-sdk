<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchDeleteResponseResults;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResponse extends DTO
{
    public BatchDeleteResponseResults $results;
}
