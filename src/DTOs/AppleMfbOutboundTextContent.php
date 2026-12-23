<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTextContent extends DTO
{
    public Type18 $type;

    #[Length(min: 1, max: 7000)]
    public string $text;
}
