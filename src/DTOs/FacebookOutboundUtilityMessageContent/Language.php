<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\FacebookOutboundUtilityMessageContent;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Language extends DTO
{
    #[Required, Length(min: 0, max: 5)]
    public string $code;
}
