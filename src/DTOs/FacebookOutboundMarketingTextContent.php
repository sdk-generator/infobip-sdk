<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundMarketingMessageAllowedContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookOutboundMarketingTextContent extends DTO
{
    #[Required]
    public FacebookOutboundMarketingMessageAllowedContentType $type;

    #[Required]
    public FacebookOutboundMarketingTextPayload $payload;
}
