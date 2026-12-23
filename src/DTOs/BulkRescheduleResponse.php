<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkRescheduleResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public string $sendAt;
}
