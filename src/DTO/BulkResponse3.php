<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkResponse3 extends DTO
{
    #[Required]
    public string $validationRequestId;
}
