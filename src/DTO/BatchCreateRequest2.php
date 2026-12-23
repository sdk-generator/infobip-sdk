<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchCreateRequest2People;
use \SDKRuntime\Models\DTO;

final class BatchCreateRequest2 extends DTO
{
    public BatchCreateRequest2People $people;
}
