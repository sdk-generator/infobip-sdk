<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchDeleteRequest2People;
use \SDKRuntime\Models\DTO;

final class BatchDeleteRequest2 extends DTO
{
    public BatchDeleteRequest2People $people;
}
