<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WhatsappSystemReportsSystemEventType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class WhatsappSystemReportsSystemEvent extends DTO
{
    #[RequestOnly]
    public string $description;

    #[RequestOnly]
    public string $hash;

    #[RequestOnly]
    public WhatsappSystemReportsSystemEventType $type;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $userNumber;
}
