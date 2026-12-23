<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkStatusResponseBulks;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse extends DTO
{
    #[Required]
    public BulkStatusResponseBulks $bulks;

    #[Required]
    public string $externalBulkId;
}
