<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse3 extends DTO
{
    public string $bulkId;

    public BulkStatus $status;
}
