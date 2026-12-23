<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbMessageDestinations;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbMessage extends DTO
{
    #[Required]
    public AppleMfbOutboundMessageContent $content;

    #[Required, Items(min: 1)]
    public AppleMfbMessageDestinations $destinations;

    public NonMsisdnMessageFailoverOptions5 $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks9 $webhooks;
}
