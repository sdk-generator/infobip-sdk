<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateCardContentButtons;
use \SDKRuntime\Attributes\{Discriminator, Items, Required};
use \SDKRuntime\Models\DTO;

final class TemplateCardContent extends DTO
{
    #[Discriminator('type', ['NAMED_PARAMETERS' => TemplateNamedBodyContent::class, 'POSITIONAL_PARAMETERS' => TemplatePositionalBodyContent::class])]
    public TemplateNamedBodyContent|TemplatePositionalBodyContent $body;

    #[Items(min: 1, max: 2)]
    public TemplateCardContentButtons $buttons;

    #[Discriminator('type', ['DOCUMENT' => TemplateDocumentHeaderContent::class, 'GIF' => TemplateGifHeaderContent::class, 'IMAGE' => TemplateImageHeaderContent::class, 'LOCATION' => TemplateLocationHeaderContent::class, 'TEXT' => TemplateTextHeaderContent::class, 'TEXT_NAMED_PARAMETERS' => TemplateTextNamedParametersHeaderContent::class, 'VIDEO' => TemplateVideoHeaderContent::class]), Required]
    public TemplateDocumentHeaderContent|TemplateGifHeaderContent|TemplateImageHeaderContent|TemplateLocationHeaderContent|TemplateTextHeaderContent|TemplateTextNamedParametersHeaderContent|TemplateVideoHeaderContent $header;
}
