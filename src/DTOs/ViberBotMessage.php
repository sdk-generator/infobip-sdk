<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotToDestinationArray;
use \InfobipSDK\DTOs\ViberBot\Resource1\Messages\Post\{AdvancedWebhooksWithSeen, NonMsisdnMessageFailoverOptions};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => ViberBotOutboundCarouselContent::class, 'CONTACT' => ViberBotOutboundContactContent::class, 'FILE' => ViberBotOutboundFileContent::class, 'IMAGE' => ViberBotOutboundImageContent::class, 'LOCATION' => ViberBotOutboundLocationContent::class, 'STICKER' => ViberBotOutboundStickerContent::class, 'TEXT' => ViberBotOutboundTextContent::class, 'URL' => ViberBotOutboundUrlContent::class, 'VIDEO' => ViberBotOutboundVideoContent::class]), Required]
    public ViberBotOutboundCarouselContent|ViberBotOutboundContactContent|ViberBotOutboundFileContent|ViberBotOutboundImageContent|ViberBotOutboundLocationContent|ViberBotOutboundStickerContent|ViberBotOutboundTextContent|ViberBotOutboundUrlContent|ViberBotOutboundVideoContent $content;

    #[Required]
    public ViberBotToDestinationArray $destinations;

    public NonMsisdnMessageFailoverOptions $options;

    #[Required]
    public string $sender;

    public AdvancedWebhooksWithSeen $webhooks;
}
