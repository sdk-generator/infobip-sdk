<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbEventDestinations;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbEvent extends DTO
{
    public AppleMfbOutboundEventContent $content;

    #[Required, Items(min: 1)]
    public AppleMfbEventDestinations $destinations;

    public AppleMfbEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
