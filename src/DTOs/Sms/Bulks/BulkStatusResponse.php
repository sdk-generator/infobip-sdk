<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Bulks;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse extends DTO
{
    public string $bulkId;

    public BulkStatus $status;
}
