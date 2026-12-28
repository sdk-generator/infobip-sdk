<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateInnerCardContentArray;
use \InfobipSDK\Enums\{RcsTemplateContentType, Width};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateCarouselContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    #[Required]
    public Width $cardWidth;

    #[Required, Length(min: 2, max: 10)]
    public RcsTemplateInnerCardContentArray $contents;
}
