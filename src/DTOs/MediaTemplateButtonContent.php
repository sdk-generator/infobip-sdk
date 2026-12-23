<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MediaTemplateButtonContent extends DTO
{
    #[RequestOnly]
    public string $quickReplyPayload;

    #[RequestOnly]
    public string $urlPlaceholder;
}
