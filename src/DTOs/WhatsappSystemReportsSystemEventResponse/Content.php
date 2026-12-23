<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappSystemReportsSystemEventResponse;

use \InfobipSDK\Enums\Type24;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    #[RequestOnly]
    public string $description;

    #[RequestOnly]
    public string $hash;

    #[RequestOnly]
    public Type24 $type;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $userNumber;
}
