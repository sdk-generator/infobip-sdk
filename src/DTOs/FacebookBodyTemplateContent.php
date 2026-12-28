<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookBodyContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class FacebookBodyTemplateContent extends DTO
{
    #[Required]
    public FacebookBodyContentType $type;

    #[Discriminator('type', ['BUTTON' => ButtonFacebookTemplatePayload::class, 'GENERIC' => GenericFacebookTemplatePayload::class, 'MARKETING_MESSAGE' => MarketingMessageFacebookTemplatePayload::class, 'OPT_IN' => OptInFacebookTemplatePayload::class, 'OPT_IN_CAROUSEL' => OptInCarouselFacebookTemplatePayload::class]), Required]
    public ButtonFacebookTemplatePayload|GenericFacebookTemplatePayload|MarketingMessageFacebookTemplatePayload|OptInCarouselFacebookTemplatePayload|OptInFacebookTemplatePayload $payload;
}
