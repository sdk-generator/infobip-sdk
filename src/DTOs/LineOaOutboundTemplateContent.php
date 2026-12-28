<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOaOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaOutboundTemplateContent extends DTO
{
    #[Required]
    public LineOaOutboundContentType $type;

    #[Required, Length(min: 0, max: 400)]
    public string $altText;

    #[Discriminator('type', ['BUTTONS' => ButtonsLineTemplatePayload::class, 'CAROUSEL' => CarouselLineTemplatePayload::class, 'CONFIRM' => ConfirmLineTemplatePayload::class, 'IMAGE_CAROUSEL' => ImageCarouselLineTemplatePayload::class]), Required]
    public ButtonsLineTemplatePayload|CarouselLineTemplatePayload|ConfirmLineTemplatePayload|ImageCarouselLineTemplatePayload $template;
}
