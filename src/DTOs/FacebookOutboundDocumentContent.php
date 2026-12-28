<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundDocumentContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Required, Length(min: 0, max: 800)]
    public string $url;
}
