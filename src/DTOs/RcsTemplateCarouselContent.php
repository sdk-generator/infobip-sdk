<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateCarouselContentContents;
use \InfobipSDK\Enums\{RcsTemplateContentType, Width};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateCarouselContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    public Width $cardWidth;

    #[Items(min: 2, max: 10)]
    public RcsTemplateCarouselContentContents $contents;
}
