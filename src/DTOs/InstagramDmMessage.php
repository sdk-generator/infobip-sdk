<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotMessageDestinationArray;
use \InfobipSDK\DTOs\InstagramDmMessage\Webhooks;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InstagramDmMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => InstagramDmOutboundCarouselContent::class, 'IMAGE' => InstagramDmOutboundImageContent::class, 'RICH_CARD' => InstagramDmOutboundRichCardContent::class, 'TEXT' => InstagramDmOutboundTextContent::class]), Required]
    public InstagramDmOutboundCarouselContent|InstagramDmOutboundImageContent|InstagramDmOutboundRichCardContent|InstagramDmOutboundTextContent $content;

    #[Required]
    public ViberBotMessageDestinationArray $destinations;

    public DefaultMessageOptions $options;

    #[Required]
    public string $sender;

    public Webhooks $webhooks;
}
