<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfbOutboundAuthRequestContent;

use \InfobipSDK\Enums\InteractiveDataMessageStyle;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ReceivedMessage extends DTO
{
    public string $imageIdentifier;

    public InteractiveDataMessageStyle $style;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
