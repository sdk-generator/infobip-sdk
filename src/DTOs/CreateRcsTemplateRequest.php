<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateRcsTemplateRequest extends DTO
{
    #[Discriminator('type', ['CARD' => RcsTemplateCardContent::class, 'CAROUSEL' => RcsTemplateCarouselContent::class, 'TEXT' => RcsTemplateTextContent::class, 'TEXT_WITH_PDF' => RcsTemplateTextWithPdfContent::class]), Required]
    public RcsTemplateCardContent|RcsTemplateCarouselContent|RcsTemplateTextContent|RcsTemplateTextWithPdfContent $content;

    #[Required]
    public Strings $providers;

    #[Required, Length(min: 1, max: 20)]
    public string $templateName;
}
