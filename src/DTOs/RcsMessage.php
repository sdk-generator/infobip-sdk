<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \InfobipSDK\DTOs\Rcs\Resource2\Messages\Post\AdvancedWebhooksWithSeen;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsMessage extends DTO
{
    #[Discriminator('type', ['CARD' => RcsOutboundCardContent::class, 'CAROUSEL' => RcsOutboundCarouselContent::class, 'FILE' => RcsOutboundFileContent::class, 'PROVIDER_TEMPLATE' => RcsOutboundProviderTemplateContent::class, 'TEXT' => RcsOutboundTextContent::class]), Required]
    public RcsOutboundCardContent|RcsOutboundCarouselContent|RcsOutboundFileContent|RcsOutboundProviderTemplateContent|RcsOutboundTextContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public RcsFailoverOptions $options;

    public string $sender;

    public AdvancedWebhooksWithSeen $webhooks;
}
