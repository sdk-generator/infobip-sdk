<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchCreateResponseResults;
use \SDKRuntime\Models\DTO;

final class BatchCreateResponse extends DTO
{
    public BatchCreateResponseResults $results;
}
