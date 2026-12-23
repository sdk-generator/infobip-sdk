<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateStatusRequest extends DTO
{
    #[Required]
    public BulkStatus $status;
}
