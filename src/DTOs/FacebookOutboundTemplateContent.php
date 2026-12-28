<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundTemplateContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Discriminator('type', ['BUTTON' => ButtonFacebookTemplatePayload::class, 'GENERIC' => GenericFacebookTemplatePayload::class, 'MARKETING_MESSAGE' => MarketingMessageFacebookTemplatePayload::class, 'OPT_IN' => OptInFacebookTemplatePayload::class, 'OPT_IN_CAROUSEL' => OptInCarouselFacebookTemplatePayload::class]), Required]
    public ButtonFacebookTemplatePayload|GenericFacebookTemplatePayload|MarketingMessageFacebookTemplatePayload|OptInCarouselFacebookTemplatePayload|OptInFacebookTemplatePayload $payload;
}
