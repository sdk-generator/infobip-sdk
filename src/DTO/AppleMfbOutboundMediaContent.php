<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundMediaContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Items(min: 1)]
    public Strings $urls;
}
