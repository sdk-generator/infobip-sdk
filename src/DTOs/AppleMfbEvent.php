<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbEvent extends DTO
{
    public AppleMfbOutboundEventContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public AppleMfbEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
