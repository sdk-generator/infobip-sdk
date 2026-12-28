<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \InfobipSDK\DTOs\AppleMfb\Resource1\Messages\Post\{NonMsisdnMessageFailoverOptions, Webhooks};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbMessage extends DTO
{
    #[Required]
    public AppleMfbOutboundMessageContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public NonMsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
