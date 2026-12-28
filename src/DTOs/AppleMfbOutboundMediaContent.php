<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundMediaContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Required, Length(min: 1)]
    public Strings $urls;
}
