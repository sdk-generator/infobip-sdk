<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Bulks\Put;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkRequest extends DTO
{
    #[Required]
    public string $sendAt;
}
