<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappSystemReportsSystemEventResponse;

use \InfobipSDK\Enums\WhatsappSystemReportsSystemEventResponse\ContentType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    #[RequestOnly]
    public string $description;

    #[RequestOnly]
    public string $hash;

    #[RequestOnly]
    public ContentType $type;

    #[RequestOnly]
    public string $userId;

    #[RequestOnly]
    public string $userNumber;
}
