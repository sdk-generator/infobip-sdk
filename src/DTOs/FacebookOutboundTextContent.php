<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundTextContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Required, Length(min: 0, max: 2000)]
    public string $text;
}
