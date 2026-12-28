<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class NcResponseAsyncDetails extends DTO
{
    #[ResponseOnly]
    public string $messageId;

    public NcStatus $status;

    #[ResponseOnly]
    public string $to;
}
