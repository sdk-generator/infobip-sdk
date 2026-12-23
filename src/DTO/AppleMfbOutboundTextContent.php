<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTextContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Length(min: 1, max: 7000)]
    public string $text;
}
