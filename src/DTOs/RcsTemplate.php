<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsTemplateApiStatus, RcsTemplateContentType};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplate extends DTO
{
    #[Discriminator('type', ['CARD' => RcsTemplateCardContent::class, 'CAROUSEL' => RcsTemplateCarouselContent::class, 'TEXT' => RcsTemplateTextContent::class, 'TEXT_WITH_PDF' => RcsTemplateTextWithPdfContent::class]), Required]
    public RcsTemplateCardContent|RcsTemplateCarouselContent|RcsTemplateTextContent|RcsTemplateTextWithPdfContent $content;

    #[Required]
    public string $lastUpdate;

    #[Required]
    public string $name;

    #[Required]
    public RcsTemplateApiStatus $status;

    #[Required]
    public RcsTemplateContentType $type;
}
