<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class WebRtcDestination extends DTO
{
    public DestinationType $type;

    public string $displayName;

    public HangupRestriction $hangupRestriction;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$'), Length(min: 1)]
    public string $identity;
}
