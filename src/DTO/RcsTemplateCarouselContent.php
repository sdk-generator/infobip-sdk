<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsTemplateCarouselContentContents;
use \InfobipSDK\Enums\{Height, RcsTemplateContentType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateCarouselContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    public Height $cardWidth;

    #[Items(min: 2, max: 10)]
    public RcsTemplateCarouselContentContents $contents;
}
