<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkScheduleResponseBulks;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkScheduleResponse extends DTO
{
    #[Required]
    public BulkScheduleResponseBulks $bulks;

    #[Required]
    public string $externalBulkId;
}
