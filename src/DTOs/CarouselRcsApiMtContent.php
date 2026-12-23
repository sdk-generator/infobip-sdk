<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CarouselRcsApiMtContentContents, CarouselRcsApiMtContentSuggestions};
use \InfobipSDK\Enums\{FreeFormRcsApiMtContentType, Width};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CarouselRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    public Width $cardWidth;

    #[Items(min: 2, max: 10)]
    public CarouselRcsApiMtContentContents $contents;

    #[Items(min: 0, max: 10)]
    public CarouselRcsApiMtContentSuggestions $suggestions;
}
