<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource1\Bulks\Status\Get;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse extends DTO
{
    public string $bulkId;

    public BulkStatus $status;
}
