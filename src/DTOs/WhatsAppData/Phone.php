<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsAppData;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Phone extends DTO
{
    #[RequestOnly]
    public string $phone;

    #[RequestOnly]
    public string $type;

    #[RequestOnly]
    public string $waId;
}
