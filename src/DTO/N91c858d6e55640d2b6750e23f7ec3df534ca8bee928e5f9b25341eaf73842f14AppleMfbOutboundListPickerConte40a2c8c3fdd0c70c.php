<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14InteractiveDataMessageStyle;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundListPickerConte40a2c8c3fdd0c70c extends DTO
{
    public string $imageIdentifier;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14InteractiveDataMessageStyle $style;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
