<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\AppleMfbOutboundMediaContentType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundMediaContent extends DTO
{
    public AppleMfbOutboundMediaContentType $type;

    #[Items(min: 1)]
    public Strings $urls;
}
