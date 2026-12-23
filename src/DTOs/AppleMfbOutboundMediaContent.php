<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundMediaContent extends DTO
{
    public Type18 $type;

    #[Items(min: 1)]
    public Strings $urls;
}
