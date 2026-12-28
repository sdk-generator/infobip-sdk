<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTextContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Required, Length(min: 1, max: 7000)]
    public string $text;
}
