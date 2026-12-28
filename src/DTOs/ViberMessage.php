<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \InfobipSDK\DTOs\Viber\Resource2\Messages\Post\AdvancedWebhooksWithSeen;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => ViberOutboundCarouselContent::class, 'FILE' => ViberOutboundFileContent::class, 'IMAGE' => ViberOutboundImageContent::class, 'QUICK_REPLY' => ViberOutboundQuickReplyContent::class, 'TEMPLATE' => ViberOutboundTransactionalTemplateContent::class, 'TEXT' => ViberOutboundTextContent::class, 'VIDEO' => ViberOutboundVideoContent::class]), Required]
    public ViberOutboundCarouselContent|ViberOutboundFileContent|ViberOutboundImageContent|ViberOutboundQuickReplyContent|ViberOutboundTextContent|ViberOutboundTransactionalTemplateContent|ViberOutboundVideoContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public ViberMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public AdvancedWebhooksWithSeen $webhooks;
}
