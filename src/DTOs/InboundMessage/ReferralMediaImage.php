<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundMessage;

use \InfobipSDK\Enums\MediaType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ReferralMediaImage extends DTO
{
    public MediaType $type;

    #[RequestOnly]
    public string $url;
}
