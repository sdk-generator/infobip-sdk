<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => ViberBotOutboundCarouselContent::class, 'CONTACT' => ViberBotOutboundContactContent::class, 'FILE' => ViberBotOutboundFileContent::class, 'IMAGE' => ViberBotOutboundImageContent::class, 'LOCATION' => ViberBotOutboundLocationContent::class, 'STICKER' => ViberBotOutboundStickerContent::class, 'TEXT' => ViberBotOutboundTextContent::class, 'URL' => ViberBotOutboundUrlContent::class, 'VIDEO' => ViberBotOutboundVideoContent::class]), Required]
    public ViberBotOutboundCarouselContent|ViberBotOutboundContactContent|ViberBotOutboundFileContent|ViberBotOutboundImageContent|ViberBotOutboundLocationContent|ViberBotOutboundStickerContent|ViberBotOutboundTextContent|ViberBotOutboundUrlContent|ViberBotOutboundVideoContent $content;

    #[Required]
    public ViberBotMessageDestinations $destinations;

    public NonMsisdnMessageFailoverOptions $options;

    #[Required]
    public string $sender;

    public AdvancedWebhooksWithSeen $webhooks;
}
