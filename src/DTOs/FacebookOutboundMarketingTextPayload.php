<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundMarketingTextPayload extends DTO
{
    #[Required, Length(min: 0, max: 2000)]
    public string $text;
}
