<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Bulks\Status\Get;

use \InfobipSDK\Enums\BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse extends DTO
{
    public string $bulkId;

    #[Required]
    public BulkStatus $status;
}
