<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundPayRequestContentReceivedMessage extends DTO
{
    public string $imageIdentifier;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
