<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsMessage extends DTO
{
    #[Discriminator('type', ['CARD' => RcsOutboundCardContent::class, 'CAROUSEL' => RcsOutboundCarouselContent::class, 'FILE' => RcsOutboundFileContent::class, 'PROVIDER_TEMPLATE' => RcsOutboundProviderTemplateContent::class, 'TEXT' => RcsOutboundTextContent::class]), Required]
    public RcsOutboundCardContent|RcsOutboundCarouselContent|RcsOutboundFileContent|RcsOutboundProviderTemplateContent|RcsOutboundTextContent $content;

    #[Required, Items(min: 1)]
    public RcsMessageDestinations $destinations;

    public RcsFailoverOptions $options;

    public string $sender;

    public AdvancedWebhooksWithSeen4 $webhooks;
}
