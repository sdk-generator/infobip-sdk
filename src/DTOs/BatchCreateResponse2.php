<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchCreateResponse2Results;
use \SDKRuntime\Models\DTO;

final class BatchCreateResponse2 extends DTO
{
    public BatchCreateResponse2Results $results;
}
