<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkUpdateStatusResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public BulkStatus $status;
}
