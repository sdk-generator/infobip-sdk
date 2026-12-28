<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundMarketingMessageAllowedContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundMarketingTemplateContent extends DTO
{
    #[Required]
    public FacebookOutboundMarketingMessageAllowedContentType $type;

    #[Discriminator('type', ['BUTTON' => ButtonFacebookTemplatePayload::class, 'GENERIC' => GenericFacebookTemplatePayload::class, 'MARKETING_MESSAGE' => MarketingMessageFacebookTemplatePayload::class, 'OPT_IN' => OptInFacebookTemplatePayload::class, 'OPT_IN_CAROUSEL' => OptInCarouselFacebookTemplatePayload::class]), Required]
    public ButtonFacebookTemplatePayload|GenericFacebookTemplatePayload|MarketingMessageFacebookTemplatePayload|OptInCarouselFacebookTemplatePayload|OptInFacebookTemplatePayload $payload;
}
