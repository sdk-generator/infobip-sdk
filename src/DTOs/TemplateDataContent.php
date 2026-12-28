<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateButtonContentArray;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class TemplateDataContent extends DTO
{
    #[Discriminator('type', ['NAMED_PARAMETERS' => TemplateNamedBodyContent::class, 'POSITIONAL_PARAMETERS' => TemplatePositionalBodyContent::class]), Required]
    public TemplateNamedBodyContent|TemplatePositionalBodyContent $body;

    public TemplateButtonContentArray $buttons;

    public TemplateCarouselContent $carousel;

    #[Discriminator('type', ['DOCUMENT' => TemplateDocumentHeaderContent::class, 'GIF' => TemplateGifHeaderContent::class, 'IMAGE' => TemplateImageHeaderContent::class, 'LOCATION' => TemplateLocationHeaderContent::class, 'TEXT' => TemplateTextHeaderContent::class, 'TEXT_NAMED_PARAMETERS' => TemplateTextNamedParametersHeaderContent::class, 'VIDEO' => TemplateVideoHeaderContent::class])]
    public TemplateDocumentHeaderContent|TemplateGifHeaderContent|TemplateImageHeaderContent|TemplateLocationHeaderContent|TemplateTextHeaderContent|TemplateTextNamedParametersHeaderContent|TemplateVideoHeaderContent $header;

    public TemplateLimitedTimeOfferContent $limitedTimeOffer;

    public TemplateOrderStatusContent $orderStatus;
}
