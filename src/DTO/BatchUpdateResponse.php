<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchUpdateResponseResults;
use \SDKRuntime\Models\DTO;

final class BatchUpdateResponse extends DTO
{
    public BatchUpdateResponseResults $results;
}
