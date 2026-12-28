<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkInfoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkScheduleResponse extends DTO
{
    #[Required]
    public BulkInfoArray $bulks;

    #[Required]
    public string $externalBulkId;
}
