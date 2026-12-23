<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkResponse2Calls;
use \SDKRuntime\Models\DTO;

final class BulkResponse2 extends DTO
{
    public string $bulkId;

    public BulkResponse2Calls $calls;
}
