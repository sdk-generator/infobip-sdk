<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundTextContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    public ButtonWithAction $button;

    #[Required, Length(min: 0, max: 1000)]
    public string $text;
}
