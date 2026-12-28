<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveBlocklistEvent\Post;

use \InfobipSDK\DTOs\{CampaignReference, InboundMessageReference, OutboundMessageReference};
use \InfobipSDK\Enums\{EventSourceType, ViewableChannel};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    public CampaignReference $campaignReference;

    public ViewableChannel $channel;

    #[Required]
    public string $destination;

    public InboundMessageReference $inboundMessageReference;

    public OutboundMessageReference $outboundMessageReference;

    public string $sender;

    #[Required]
    public EventSourceType $sourceType;
}
